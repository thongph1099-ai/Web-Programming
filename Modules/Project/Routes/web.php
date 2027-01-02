<?php

use Illuminate\Support\Facades\Route;
use App\Training\Routes as ExampleRoutes;

// Đây là điểm vào thực hành, không tuyên bố module nghiệp vụ đã hoàn thành.
// Scanner lõi đã bọc web + module.active:Project; vẫn phải thêm auth/can ở đây.
Route::redirect('/modules/project', '/modules/project/examples')
    ->middleware(['auth', 'can:access Project'])->name('modules.project.index');
ExampleRoutes::register('Project', 'project');

// MF-04: trang mốc bàn giao (tuần 1, dữ liệu giả)
Route::get('/modules/project/milestones', fn () => view()->file(__DIR__.'/../Resources/views/milestones/index.blade.php'))
    ->middleware(['auth', 'can:access Project'])->name('modules.project.milestones');

// MF-01: Xem thử giao diện trên môi trường local.
if (app()->environment('local')) {

    Route::middleware(['auth', 'can:access Project'])
        ->group(function () {

            $previewProjects = collect([
                [
                    'code' => 'PRJ-001',
                    'name' => 'Website bán hàng',
                    'manager' => 'Nguyễn Gia Hiếu',
                    'avatar' => 'GH',
                    'color' => 'prj-indigo',
                    'deadline' => '30/03/2027',
                    'status' => 'active',
                    'label' => 'Đang thực hiện',
                    'objective' => 'Xây dựng website hỗ trợ bán hàng trực tuyến.',
                ],
                [
                    'code' => 'PRJ-002',
                    'name' => 'Ứng dụng quản lý kho',
                    'manager' => 'Nguyễn Thanh Tuấn',
                    'avatar' => 'TT',
                    'color' => 'prj-blue',
                    'deadline' => '15/04/2027',
                    'status' => 'draft',
                    'label' => 'Nháp',
                    'objective' => 'Theo dõi nhập kho, xuất kho và tồn kho.',
                ],
                [
                    'code' => 'PRJ-003',
                    'name' => 'Hệ thống quản lý nhân sự',
                    'manager' => 'Phạm Hoàng Thông',
                    'avatar' => 'HT',
                    'color' => 'prj-green',
                    'deadline' => '20/02/2027',
                    'status' => 'completed',
                    'label' => 'Hoàn tất',
                    'objective' => 'Quản lý hồ sơ và thông tin nhân sự.',
                ],
            ]);

            // Danh sách dự án minh họa.
            Route::get('/modules/project/preview',
                function () use ($previewProjects) {

                    return view('project::projects.index', [
                        'projects' => $previewProjects,
                    ]);

                }
            )->name('modules.project.preview');

            // Chi tiết dự án minh họa.
            Route::get('/modules/project/preview/{code}',
                function (string $code) use ($previewProjects) {

                    $project = $previewProjects->firstWhere('code', $code);

                    abort_if(!$project, 404);

                    $tabLabels = [
                        'overview' => 'Tổng quan',
                        'members' => 'Thành viên',
                        'tasks' => 'Công việc',
                        'progress' => 'Tiến độ',
                        'milestones' => 'Nghiệm thu',
                        'closure' => 'Đóng dự án',
                        'wbs' => 'AI gợi ý WBS',
                        'risks' => 'AI rủi ro',
                        'audits' => 'Lịch sử',
                    ];

                    $activeTab = request()->query('tab', 'overview');

                    abort_unless(
                        is_string($activeTab)
                        && array_key_exists($activeTab, $tabLabels),
                        404
                    );

                    $projectTabs = [];

                    foreach ($tabLabels as $key => $label) {

                        $projectTabs[$key] = [
                            'label' => $label,

                            'url' => route(
                                'modules.project.preview.show',
                                [
                                    'code' => $code,
                                    'tab' => $key,
                                ]
                            ),
                        ];
                    }

                    return view('project::projects.show', [
                        'projectHeader' => $project,
                        'projectTabs' => $projectTabs,
                        'activeTab' => $activeTab,
                        'projectListUrl' => route('modules.project.preview'),
                    ]);

                }
            )->name('modules.project.preview.show');
        });

        

// MF-05: xem thử màn hình đóng dự án trên local (dữ liệu giả).
if (app()->environment('local')) {
    Route::get('/modules/project/closure-preview', [\Modules\Project\Http\Controllers\ClosureController::class, 'preview'])
        ->middleware(['auth', 'can:access Project'])
        ->name('modules.project.preview.closure');
}

}