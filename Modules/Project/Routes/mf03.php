<?php

use Illuminate\Support\Facades\Route;
use Modules\Project\Http\Controllers\TaskProgressController;

// PRJ-MF-03: đường dẫn theo dõi tiến độ. File này được gọi từ Routes/web.php.
Route::middleware(['auth', 'can:access Project'])
    ->prefix('modules/project/projects/{project}')
    ->name('modules.project.progress.')
    ->whereNumber(['project', 'task'])
    ->group(function () {
        // GET = mở trang, POST = gửi form
        Route::get('/progress', [TaskProgressController::class, 'index'])->name('index');
        Route::get('/tasks/{task}/progress', [TaskProgressController::class, 'show'])->name('show');
        Route::post('/tasks/{task}/progress', [TaskProgressController::class, 'update'])->name('update');
    });
