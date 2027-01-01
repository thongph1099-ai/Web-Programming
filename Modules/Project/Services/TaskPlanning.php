<?php

namespace Modules\Project\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectMember;
use Modules\Project\Models\Task;

// PRJ-MF-02: tạo công việc, cây công việc và giao việc.
final class TaskPlanning
{
    public const PRIORITIES = ['low' => 'Thấp', 'normal' => 'Bình thường', 'high' => 'Cao', 'urgent' => 'Khẩn cấp'];

    public function __construct(private ProjectAccess $access, private ProjectAudit $audit) {}

    // Mã dạng 1.2.3 nên sắp theo số tự nhiên là ra đúng thứ tự cây, việc con nằm ngay dưới việc cha.
    public function tree(Project $project): Collection
    {
        return Task::query()->where('project_id', $project->id)->with('assignee:id,name')->get()
            ->sortBy('code', SORT_NATURAL)->values();
    }

    // Người nhận việc phải là thành viên nội bộ đang tham gia và còn quyền vào module.
    public function assignableMembers(Project $project): Collection
    {
        return $project->members()->with('user:id,name,is_super_admin')
            ->where('status', ProjectMember::ACTIVE)
            ->whereIn('role', [ProjectMember::MEMBER, ProjectMember::ACCEPTOR])
            ->get()->pluck('user')
            ->filter(fn (?User $user) => $user?->can('access Project'))
            ->sortBy('name')->values();
    }

    public function create(User $actor, int $projectId, array $data): Task
    {
        return DB::transaction(function () use ($actor, $projectId, $data) {
            $project = $this->lockProject($actor, $projectId);
            $key = strtolower($data['idempotency_key']);
            // Đã khóa dự án nên hai lần gửi cùng key không thể cùng lọt qua bước này.
            $existing = Task::query()->where('project_id', $project->id)->where('idempotency_key', $key)->first();
            if ($existing) return $existing;

            $parentId = isset($data['parent_id']) ? (int) $data['parent_id'] : null;
            $assigneeId = isset($data['assignee_id']) ? (int) $data['assignee_id'] : null;
            $this->checkAssignee($project, $assigneeId);

            $task = Task::create([
                'project_id' => $project->id,
                'parent_id' => $parentId,
                'code' => $this->nextCode($project, $parentId),
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'expected_result' => $data['expected_result'] ?? null,
                'source_ref' => $data['source_ref'] ?? null,
                'estimate_minutes' => $data['estimate_minutes'] ?? null,
                'start_on' => $data['start_on'] ?? null,
                'due_on' => $data['due_on'] ?? null,
                'priority' => $data['priority'],
                'is_required' => (bool) $data['is_required'],
                'assignee_id' => $assigneeId,
                'plan_state' => 'draft',
                'status' => 'todo',
                'version' => 1,
                'idempotency_key' => $key,
                'created_by' => $actor->id,
            ]);
            $this->audit->record($actor, $project, 'task.created', $task, [], [
                'code' => $task->code, 'title' => $task->title, 'parent_id' => $task->parent_id,
                'assignee_id' => $task->assignee_id, 'estimate_minutes' => $task->estimate_minutes,
                'start_on' => $task->start_on?->toDateString(), 'due_on' => $task->due_on?->toDateString(),
                'priority' => $task->priority, 'is_required' => $task->is_required, 'version' => $task->version,
            ], null, (string) Str::uuid());
            return $task;
        }, 3);
    }

    public function assign(User $actor, int $projectId, int $taskId, ?int $assigneeId, int $expectedVersion): Task
    {
        return DB::transaction(function () use ($actor, $projectId, $taskId, $assigneeId, $expectedVersion) {
            $project = $this->lockProject($actor, $projectId);
            $task = Task::query()->where('project_id', $project->id)->lockForUpdate()->findOrFail($taskId);
            abort_if($task->version !== $expectedVersion, 409, 'Công việc đã được cập nhật. Vui lòng tải lại trang.');
            // shortcut: chưa cho đổi người khi kế hoạch đã chốt, mở lại khi nhóm chốt nơi lưu lịch sử kế hoạch và lý do.
            if ($task->plan_state !== 'draft') {
                throw ValidationException::withMessages(['assignee_id' => 'Kế hoạch đã chốt, chưa hỗ trợ đổi người nhận.']);
            }
            if ($task->assignee_id === $assigneeId) return $task;
            $this->checkAssignee($project, $assigneeId);

            $before = ['assignee_id' => $task->assignee_id, 'version' => $task->version];
            $task->update(['assignee_id' => $assigneeId, 'version' => $task->version + 1]);
            $this->audit->record($actor, $project, 'task.assigned', $task, $before, [
                'assignee_id' => $task->assignee_id, 'version' => $task->version,
            ], null, (string) Str::uuid());
            return $task;
        }, 3);
    }

    // Khóa theo thứ tự dự án -> công việc. Quyền manage_plan: chủ trì và dự án đang thực hiện.
    private function lockProject(User $actor, int $projectId): Project
    {
        $project = Project::query()->lockForUpdate()->findOrFail($projectId);
        $this->access->authorize($actor, 'manage_plan', $project);
        return $project;
    }

    private function checkAssignee(Project $project, ?int $assigneeId): void
    {
        if ($assigneeId !== null && !$this->assignableMembers($project)->contains('id', $assigneeId)) {
            throw ValidationException::withMessages(['assignee_id' => 'Người nhận phải là thành viên đang tham gia dự án.']);
        }
    }

    private function nextCode(Project $project, ?int $parentId): string
    {
        $tasks = Task::query()->where('project_id', $project->id);
        $prefix = '';
        if ($parentId !== null) {
            $parent = (clone $tasks)->find($parentId);
            if (!$parent) throw ValidationException::withMessages(['parent_id' => 'Công việc cha không thuộc dự án này.']);
            $prefix = $parent->code.'.';
        }
        $last = $tasks->where('parent_id', $parentId)->pluck('code')
            ->max(fn (string $code) => (int) Str::afterLast($code, '.'));
        $code = $prefix.($last + 1);
        if (strlen($code) > 40) throw ValidationException::withMessages(['parent_id' => 'Cây công việc quá sâu.']);
        return $code;
    }
}
