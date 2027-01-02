<?php

namespace Modules\Project\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Modules\Project\Exceptions\ProgressRuleException;
use Modules\Project\Models\Project;
use Modules\Project\Models\Task;
use Modules\Project\Models\TaskUpdate;

// PRJ-MF-03: luật cập nhật tiến độ công việc. Báo và gỡ vướng mắc, đính chính số phút làm ở tuần 3.
final class TaskProgressService
{
    public function __construct(private TaskProgressAccess $access, private ProjectAudit $audit) {}

    /**
     * Đổi trạng thái, nộp minh chứng, ghi giờ hoặc ghi chú.
     * Tất cả nằm trong transaction: lỗi ở dòng nào thì database quay về như chưa có gì.
     */
    public function updateProgress(User $actor, int $projectId, int $taskId, array $data, int $version, string $key): TaskUpdate
    {
        $minutes = isset($data['minutes_spent']) ? (int) $data['minutes_spent'] : null;
        $input = [
            'to_status' => $data['to_status'],
            'note' => $data['note'] ?? null,
            'evidence_ref' => $data['evidence_ref'] ?? null,
            'evidence_version' => $data['evidence_version'] ?? null,
            'minutes_spent' => $minutes,
            // Form điền sẵn ngày hôm nay, nên không ghi phút thì bỏ luôn ngày
            'worked_on' => $minutes === null ? null : $data['worked_on'],
        ];
        $key = strtolower($key);
        // "Vân tay" của yêu cầu: cùng key mà vân tay khác nghĩa là nội dung đã bị đổi
        $hash = hash('sha256', json_encode(['task.progress', $taskId, $actor->id, $input], JSON_THROW_ON_ERROR));

        return DB::transaction(function () use ($actor, $projectId, $taskId, $input, $version, $key, $hash) {
            // 1. Khóa dự án trước, công việc sau (cả nhóm cùng thứ tự để không khóa chéo nhau)
            $project = Project::query()->lockForUpdate()->findOrFail($projectId);
            $task = Task::query()->where('project_id', $project->id)->lockForUpdate()->findOrFail($taskId);

            // 2. Quyền
            $this->access->ensure($this->access->canWork($actor, $project, $task),
                'Chỉ chủ trì hoặc người nhận việc được cập nhật tiến độ.');

            // 3. Dự án đang chạy và kế hoạch đã chốt
            if ($project->status !== Project::ACTIVE) {
                throw new ProgressRuleException(['Dự án không ở trạng thái đang thực hiện nên không cập nhật được.']);
            }
            if ($task->plan_state !== 'published') {
                throw new ProgressRuleException(['Kế hoạch của công việc này chưa được chốt.']);
            }

            // 4. Bấm Lưu 2 lần: lần sau trả lại kết quả cũ, không ghi thêm
            $old = TaskUpdate::query()->where('project_id', $project->id)->where('idempotency_key', $key)->first();
            if ($old) {
                abort_unless(hash_equals($old->request_hash, $hash), 409,
                    'Yêu cầu này đã được dùng cho nội dung khác. Vui lòng tải lại trang.');

                return $old;
            }

            // 5. Version trên form khác version hiện tại = có người vừa sửa trước
            abort_if($task->version !== $version, 409, 'Công việc đã được người khác cập nhật. Vui lòng tải lại trang.');

            // 6. Luật chuyển trạng thái
            $from = $task->status;
            $to = $input['to_status'];
            if (TaskStatus::canMove($from, $to) && TaskStatus::managerOnly($from, $to)) {
                $this->access->ensure($this->access->isManager($actor, $project),
                    'Chỉ chủ trì được xác nhận hoàn tất, trả lại hoặc mở lại công việc.');
            }
            $missing = $this->missingConditions($task, $from, $to, $input);
            if ($missing !== []) {
                throw new ProgressRuleException($missing);
            }

            // 7. Lưu trạng thái mới, thêm 1 dòng lịch sử và ghi nhật ký chung của dự án
            $before = ['status' => $from, 'version' => $task->version];
            $task->update(['status' => $to, 'version' => $task->version + 1]);
            $update = TaskUpdate::create($input + [
                'project_id' => $project->id,
                'task_id' => $task->id,
                'task_version' => $task->version,
                'from_status' => $from,
                'actor_id' => $actor->id,
                'idempotency_key' => $key,
                'request_hash' => $hash,
            ]);
            $this->audit->record($actor, $project, 'task.progress', $task, $before,
                ['status' => $to, 'version' => $task->version], $input['note'], $key);

            return $update;
        }, 3);
    }

    /** Mã các công việc đứng trước mà chưa xong. */
    public function unfinishedPredecessors(Task $task): array
    {
        // JOIN giống SQL Server: lấy mã của những việc mà việc này phải chờ
        return DB::table('prj_task_dependencies as d')
            ->join('prj_tasks as t', 't.id', '=', 'd.depends_on_task_id')
            ->where('d.task_id', $task->id)
            ->where('t.status', '<>', TaskStatus::DONE)
            ->pluck('t.code')->sort(SORT_NATURAL)->values()->all();
    }

    /**
     * Liệt kê MỌI điều kiện còn thiếu để người dùng sửa một lần. Mảng rỗng = được phép.
     *
     * @return array<int, string>
     */
    private function missingConditions(Task $task, string $from, string $to, array $input): array
    {
        $hasNote = trim((string) $input['note']) !== '';
        $hasEvidence = trim((string) $input['evidence_ref']) !== '';

        // Giữ nguyên trạng thái: chỉ ghi chú, nộp minh chứng hoặc ghi giờ
        if ($from === $to) {
            return $hasNote || $hasEvidence || $input['minutes_spent'] !== null
                ? []
                : ['Chưa có gì để lưu: hãy đổi trạng thái, hoặc nhập minh chứng, số phút hay ghi chú.'];
        }
        if ($to === TaskStatus::BLOCKED) {
            return ['Không chuyển thẳng sang "Bị chặn" được, phải báo vướng mắc.'];
        }
        if ($from === TaskStatus::BLOCKED) {
            return ['Công việc đang bị chặn, phải gỡ hết vướng mắc trước.'];
        }
        if (! TaskStatus::canMove($from, $to)) {
            return ['Không chuyển được từ "'.TaskStatus::LABELS[$from].'" sang "'.TaskStatus::LABELS[$to].'".'];
        }

        $missing = [];

        // Trả lại (từ chờ kiểm tra) hoặc mở lại (từ hoàn tất) đều phải nói lý do
        if ($to === TaskStatus::IN_PROGRESS && $from !== TaskStatus::TODO && ! $hasNote) {
            $missing[] = 'Phải ghi lý do vào ô ghi chú khi trả lại hoặc mở lại công việc.';
        }
        // Việc cha đã xong mà việc con lại đang làm thì dữ liệu mâu thuẫn
        if ($from === TaskStatus::DONE && $task->parent?->status === TaskStatus::DONE) {
            $missing[] = 'Công việc cha đã hoàn tất, hãy mở lại công việc cha trước.';
        }
        // Bắt đầu làm, hoặc xác nhận xong: các việc đứng trước phải xong
        if ($from === TaskStatus::TODO || $to === TaskStatus::DONE) {
            $waiting = $this->unfinishedPredecessors($task);
            if ($waiting !== []) {
                $missing[] = 'Phải chờ các công việc sau xong: '.implode(', ', $waiting).'.';
            }
        }
        if ($to === TaskStatus::REVIEW && ! $hasEvidence) {
            $missing[] = 'Phải có minh chứng khi gửi kiểm tra.';
        }
        if ($to === TaskStatus::DONE) {
            if (DB::table('prj_task_blockers')->where('task_id', $task->id)->where('status', 'open')->exists()) {
                $missing[] = 'Còn vướng mắc chưa gỡ.';
            }
            $children = $task->children()->where('status', '<>', TaskStatus::DONE)
                ->pluck('code')->sort(SORT_NATURAL)->all();
            if ($children !== []) {
                $missing[] = 'Công việc con chưa xong: '.implode(', ', $children).'.';
            }
        }

        return $missing;
    }
}
