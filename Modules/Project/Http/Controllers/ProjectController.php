<?php

namespace Modules\Project\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Project\Models\Project;
use Modules\Project\Services\ProjectAccess;
use Modules\Project\Services\ProjectCreationService;

final class ProjectController
{
    public function __construct(
        private ProjectAccess $access,
        private ProjectCreationService $creation
    ) {
    }

    /**
     * Danh sách dự án theo quyền.
     */
    public function index(Request $request): View
    {
        $projects = $this->access
            ->readableProjects($request->user())
            ->with('manager:id,name')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Project $project) => $this->present($project));

        return view('project::projects.index', [
            'projects' => $projects,
            'canCreate' => $request->user()->can('access Project'),
        ]);
    }

    /**
     * Hiển thị form tạo dự án.
     */
    public function create(Request $request): View
    {
        $user = $request->user();

        $this->access->authorizeCreate($user);

        return view('project::projects.create', [
            'managers' => $this->creation->availableManagers($user),
            'idempotencyKey' => (string) Str::uuid(),
        ]);
    }

    /**
     * Lưu dự án nháp.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $this->access->authorizeCreate($user);

        $data = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9_-]+$/',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'objective' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'scope' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'manager_id' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'start_on' => [
                'nullable',
                'date_format:Y-m-d',
            ],

            'due_on' => [
                'nullable',
                'date_format:Y-m-d',
                ...($request->filled('start_on')
                    ? ['after_or_equal:start_on']
                    : []),
            ],

            'idempotency_key' => [
                'required',
                'uuid',
            ],

            'created_by' => ['prohibited'],
            'status' => ['prohibited'],
            'visibility' => ['prohibited'],
            'version' => ['prohibited'],
            'creation_hash' => ['prohibited'],
        ], [
            'code.required' => 'Vui lòng nhập mã dự án.',
            'code.regex' => 'Mã dự án chỉ gồm chữ, số, dấu gạch ngang và gạch dưới.',
            'code.max' => 'Mã dự án không được vượt quá 50 ký tự.',
            'name.required' => 'Vui lòng nhập tên dự án.',
            'name.max' => 'Tên dự án không được vượt quá 255 ký tự.',
            'objective.max' => 'Mục tiêu không được vượt quá 5000 ký tự.',
            'scope.max' => 'Phạm vi không được vượt quá 5000 ký tự.',
            'manager_id.integer' => 'Người chủ trì không hợp lệ.',
            'start_on.date_format' => 'Ngày bắt đầu không hợp lệ.',
            'due_on.date_format' => 'Thời hạn không hợp lệ.',
            'due_on.after_or_equal' => 'Thời hạn không được trước ngày bắt đầu.',
            'idempotency_key.uuid' => 'Mã yêu cầu không hợp lệ.',
        ]);

        $project = $this->creation->create($user, $data);

        $message = $project->wasRecentlyCreated
            ? 'Đã tạo dự án nháp thành công.'
            : 'Yêu cầu này đã được xử lý trước đó.';

        if ($project->manager_id === null) {
            $message .= ' Dự án chưa có người chủ trì.';
        } elseif ($project->manager_id !== $user->id) {
            $message .= ' Dự án đã được giao cho người chủ trì đã chọn.';
        }

        return redirect()
            ->route('modules.project.projects.index')
            ->with('status', $message);
    }

    /**
     * Xem chi tiết dự án theo quyền.
     */
    public function show(Request $request, int $project): View
    {
        $record = $this->access
            ->readableProjects($request->user())
            ->with('manager:id,name')
            ->whereKey($project)
            ->firstOrFail();

        $url = route('modules.project.projects.show', [
            'project' => $record->id,
        ]);

        return view('project::projects.show', [
            'projectHeader' => $this->present($record),

            'projectTabs' => [
                'overview' => [
                    'label' => 'Tổng quan',
                    'url' => $url,
                ],
            ],

            'activeTab' => 'overview',

            'projectListUrl' => route(
                'modules.project.projects.index'
            ),

        ]);
    }

    /**
     * Định dạng dữ liệu cho giao diện Blade hiện tại.
     */
    private function present(Project $project): array
    {
        $labels = [
            Project::DRAFT => 'Nháp',
            Project::ACTIVE => 'Đang thực hiện',
            Project::PAUSED => 'Tạm dừng',
            Project::COMPLETED => 'Hoàn tất',
            Project::CANCELLED => 'Đã hủy',
        ];

        $manager = $project->manager?->name;

        return [
            'id' => $project->id,
            'code' => $project->code,
            'name' => $project->name,

            'manager_id' => $project->manager_id,
            'manager' => $manager ?? 'Chưa phân công',

            'avatar' => $manager
                ? mb_strtoupper(mb_substr($manager, 0, 1))
                : '—',

            'color' => 'prj-indigo',

            'deadline' => $project->due_on?->format('d/m/Y')
                ?? 'Chưa thiết lập',

            'start_on' => $project->start_on?->format('d/m/Y')
                ?? 'Chưa thiết lập',

            'status' => $project->status,

            'label' => $labels[$project->status]
                ?? 'Chưa xác định',

            'objective' => $project->objective
                ?? 'Chưa nhập mục tiêu',

            'scope' => $project->scope
                ?? 'Chưa nhập phạm vi',
        ];
    }
}