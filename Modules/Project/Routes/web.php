<?php

use Illuminate\Support\Facades\Route;
use App\Training\Routes as ExampleRoutes;
use Modules\Project\Http\Controllers\ProjectController;

// Điểm vào Module Project.
Route::redirect('/modules/project', '/modules/project/projects')
    ->middleware(['auth', 'can:access Project'])
    ->name('modules.project.index');

// Giữ nguyên chức năng thực hành của hệ thống.
ExampleRoutes::register('Project', 'project');

// MF-01: Quản lý dự án.
Route::middleware(['auth', 'can:access Project'])
    ->prefix('modules/project/projects')
    ->name('modules.project.projects.')
    ->group(function () {

        // Danh sách dự án.
        Route::get('/', [ProjectController::class, 'index'])
            ->name('index');

        // Giao diện tạo dự án.
        Route::get('/create', [ProjectController::class, 'create'])
            ->name('create');

        // Lưu dự án.
        Route::post('/', [ProjectController::class, 'store'])
            ->name('store');

        // Chi tiết dự án.
        Route::get('/{project}', [ProjectController::class, 'show'])
            ->whereNumber('project')
            ->name('show');

    });

// MF-04: Trang mốc bàn giao của Thông.
Route::get(
    '/modules/project/milestones',
    fn () => view()->file(
        __DIR__.'/../Resources/views/milestones/index.blade.php'
    )
)
    ->middleware(['auth', 'can:access Project'])
    ->name('modules.project.milestones');