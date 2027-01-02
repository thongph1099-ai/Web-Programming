<?php

namespace Modules\Project\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Project\Http\Requests\UpdateProgressRequest;
use Modules\Project\Models\Project;
use Modules\Project\Models\Task;
use Modules\Project\Models\TaskUpdate;
use Modules\Project\Services\ProjectAccess;
use Modules\Project\Services\TaskProgressAccess;
use Modules\Project\Services\TaskProgressService;
use Modules\Project\Services\TaskStatus;

// PRJ-MF-03: nhận yêu cầu, gọi service, trả trang về. Luật nằm ở TaskProgressService.
final class TaskProgressController
{
    // Màu của từng trạng thái, dùng class có sẵn trong layouts/styles.blade.php
    private const COLORS = [
        TaskStatus::TODO => 'prj-draft',
        TaskStatus::IN_PROGRESS => 'prj-info',
        TaskStatus::REVIEW => 'prj-warning',
        TaskStatus::DONE => 'prj-success',
        TaskStatus::BLOCKED => 'prj-error',
    ];

    public function __construct(
        private ProjectAccess $projects,
        private TaskProgressAccess $access,
        private TaskProgressService $service,
    ) {}

    /** Danh sách tiến độ của cả dự án. */
    public function index(Request $request, int $project): View
    {
        $record = $this->findProject($request, $project);
        $all = Task::query()->where('project_id', $record->id)->with('assignee:id,name')->get()
            ->sortBy('code', SORT_NATURAL);
        // Chỉ theo dõi việc đã chốt kế hoạch, việc còn nháp thì chỉ đếm
        $tasks = $all->where('plan_state', 'published')->values();

        return view('project::progress.index', $this->layoutData($record) + [
            'tasks' => $tasks,
            'draftCount' => $all->where('plan_state', 'draft')->count(),
            'counts' => $tasks->countBy('status'),
        ]);
    }

    /** Trang của 1 công việc: thông tin, form cập nhật và lịch sử. */
    public function show(Request $request, int $project, int $task): View
    {
        $record = $this->findProject($request, $project);
        // Đổi số trên đường dẫn để mở công việc của dự án khác thì trả 404
        $item = Task::query()->where('project_id', $record->id)->with('assignee:id,name')->findOrFail($task);
        $user = $request->user();
        $isManager = $this->access->isManager($user, $record);

        // Các trạng thái mà người này được chọn trong form
        $nextStatuses = array_filter(
            TaskStatus::NEXT[$item->status],
            fn (string $next) => $isManager || ! TaskStatus::managerOnly($item->status, $next),
        );

        return view('project::progress.show', $this->layoutData($record) + [
            'task' => $item,
            'updates' => TaskUpdate::query()->where('task_id', $item->id)->with('actor:id,name')
                ->orderByDesc('task_version')->paginate(20),
            'minutes' => (int) TaskUpdate::query()->where('task_id', $item->id)->sum('minutes_spent'),
            'waiting' => $this->service->unfinishedPredecessors($item),
            'nextStatuses' => $nextStatuses,
            // Chỉ để ẩn/hiện form. Kiểm tra thật nằm trong service.
            'canUpdate' => $record->status === Project::ACTIVE && $item->plan_state === 'published'
                && $this->access->canWork($user, $record, $item),
            'idempotencyKey' => (string) Str::uuid(),
        ]);
    }

    /** Bấm nút "Lưu cập nhật". */
    public function update(UpdateProgressRequest $request, int $project, int $task): RedirectResponse
    {
        $this->findProject($request, $project);
        $data = $request->validated();
        $update = $this->service->updateProgress($request->user(), $project, $task, $data,
            (int) $data['expected_version'], $data['idempotency_key']);

        // Lưu xong thì chuyển trang, để bấm F5 không gửi lại form
        return redirect()->route('modules.project.progress.show', [$project, $task])
            ->with('status', $update->wasRecentlyCreated ? 'Đã lưu cập nhật.' : 'Yêu cầu này đã được xử lý trước đó.');
    }

    // Người không thuộc dự án thì nhận 404, giống trang của MF-01 và MF-02
    private function findProject(Request $request, int $project): Project
    {
        return $this->projects->readableProjects($request->user())->with('manager:id,name')->findOrFail($project);
    }

    // Dữ liệu cho khung trang chung layouts/project.blade.php
    private function layoutData(Project $record): array
    {
        $show = fn (array $query = []) => route('modules.project.projects.show', ['project' => $record->id] + $query);

        return [
            'projectHeader' => [
                'id' => $record->id, 'code' => $record->code, 'name' => $record->name, 'status' => $record->status,
                'manager' => $record->manager?->name, 'deadline' => $record->due_on?->format('d/m/Y'),
            ],
            'projectTabs' => [
                'overview' => ['label' => 'Tổng quan', 'url' => $show()],
                'members' => ['label' => 'Thành viên', 'url' => $show(['tab' => 'members'])],
                'tasks' => ['label' => 'Công việc', 'url' => route('modules.project.tasks.index', $record->id)],
                'progress' => ['label' => 'Tiến độ', 'url' => route('modules.project.progress.index', $record->id)],
            ],
            'activeTab' => 'progress',
            'projectListUrl' => route('modules.project.projects.index'),
            'labels' => TaskStatus::LABELS,
            'colors' => self::COLORS,
        ];
    }
}
