<?php

namespace Modules\Project\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Project\Services\ProjectAccess;
use Modules\Project\Services\TaskPlanning;

// PRJ-MF-02
final class TaskController
{
    public function __construct(private ProjectAccess $access, private TaskPlanning $planning) {}

    public function index(Request $request, int $project): View
    {
        $user = $request->user();
        $record = $this->access->readableProjects($user)->with('manager:id,name')->findOrFail($project);
        $show = fn (array $query = []) => route('modules.project.projects.show', ['project' => $record->id] + $query);

        return view('project::tasks.index', [
            'projectHeader' => [
                'id' => $record->id, 'code' => $record->code, 'name' => $record->name, 'status' => $record->status,
                'manager' => $record->manager?->name, 'deadline' => $record->due_on?->format('d/m/Y'),
            ],
            'projectTabs' => [
                'overview' => ['label' => 'Tổng quan', 'url' => $show()],
                'members' => ['label' => 'Thành viên', 'url' => $show(['tab' => 'members'])],
                'tasks' => ['label' => 'Công việc', 'url' => route('modules.project.tasks.index', $record->id)],
            ],
            'activeTab' => 'tasks',
            'projectListUrl' => route('modules.project.projects.index'),
            'tasks' => $this->planning->tree($record),
            'members' => $this->planning->assignableMembers($record),
            'priorities' => TaskPlanning::PRIORITIES,
            'canManage' => $this->access->can($user, 'manage_plan', $record),
            'idempotencyKey' => (string) Str::uuid(),
        ]);
    }

    public function store(Request $request, int $project): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'parent_id' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:5000'],
            'expected_result' => ['nullable', 'string', 'max:5000'],
            'source_ref' => ['nullable', 'string', 'max:200'],
            'estimate_minutes' => ['nullable', 'integer', 'min:1', 'max:2147483647'],
            'start_on' => ['nullable', 'date_format:Y-m-d'],
            'due_on' => ['nullable', 'date_format:Y-m-d', ...($request->filled('start_on') ? ['after_or_equal:start_on'] : [])],
            'priority' => ['required', Rule::in(array_keys(TaskPlanning::PRIORITIES))],
            'is_required' => ['required', 'boolean'],
            'assignee_id' => ['nullable', 'integer', 'min:1'],
            'idempotency_key' => ['required', 'uuid'],
        ], [
            'title.required' => 'Vui lòng nhập tên công việc.',
            'title.max' => 'Tên công việc không được vượt quá 200 ký tự.',
            'estimate_minutes.*' => 'Ước lượng phải là số phút nguyên, lớn hơn 0.',
            'due_on.after_or_equal' => 'Hạn không được trước ngày bắt đầu.',
            'max' => 'Nội dung không được vượt quá :max ký tự.',
            'date_format' => 'Ngày không hợp lệ.',
        ]);
        $task = $this->planning->create($request->user(), $project, $data);

        return redirect()->route('modules.project.tasks.index', $project)->with('status', $task->wasRecentlyCreated
            ? 'Đã tạo công việc '.$task->code.'.'
            : 'Yêu cầu này đã được xử lý trước đó.');
    }

    public function assign(Request $request, int $project, int $task): RedirectResponse
    {
        $data = $request->validate([
            'assignee_id' => ['nullable', 'integer', 'min:1'],
            'expected_version' => ['required', 'integer', 'min:1'],
        ]);
        $this->planning->assign($request->user(), $project, $task,
            isset($data['assignee_id']) ? (int) $data['assignee_id'] : null, (int) $data['expected_version']);

        return redirect()->route('modules.project.tasks.index', $project)->with('status', 'Đã cập nhật người nhận việc.');
    }
}
