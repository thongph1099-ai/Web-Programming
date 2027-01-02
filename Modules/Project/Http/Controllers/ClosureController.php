<?php

namespace Modules\Project\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Modules\Project\Services\ClosureService;

class ClosureController
{
    /** Xem thử trên local bằng dữ liệu giả. Đổi trạng thái bằng ?state=ready */
    public function preview(Request $request, ClosureService $service): View
    {
        $data = $service->fixture($request->query('state') === 'ready' ? 'ready' : 'blocked');

        $labels = [
            'overview' => 'Tổng quan', 'members' => 'Thành viên', 'tasks' => 'Công việc',
            'progress' => 'Tiến độ', 'milestones' => 'Nghiệm thu', 'closure' => 'Đóng dự án',
            'wbs' => 'AI gợi ý WBS', 'risks' => 'AI rủi ro', 'audits' => 'Lịch sử',
        ];
        $tabs = [];
        foreach ($labels as $key => $label) {
            $tabs[$key] = ['label' => $label, 'url' => $key === 'closure'
                ? route('modules.project.preview.closure')
                : route('modules.project.preview.show', ['code' => 'PRJ-001', 'tab' => $key])];
        }

        return view('project::closures.show', [
            'projectHeader' => [
                'code' => 'PRJ-001', 'name' => 'Website bán hàng', 'manager' => 'Nguyễn Gia Hiếu',
                'avatar' => 'GH', 'color' => 'prj-indigo', 'deadline' => '30/03/2027',
                'status' => 'active', 'label' => 'Đang thực hiện',
            ],
            'projectTabs' => $tabs,
            'activeTab' => 'closure',
            'projectListUrl' => route('modules.project.preview'),
            'openTasks' => $data['open_tasks'],
            'conditions' => $service->conditions($data),
            'canClose' => $service->canClose($data),
        ]);
    }
}