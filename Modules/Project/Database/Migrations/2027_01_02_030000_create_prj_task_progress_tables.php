<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// PRJ-MF-03: bảng vướng mắc và bảng lịch sử tiến độ. Chạy sau migration tạo prj_tasks của MF-02.
return new class extends Migration
{
    public function up(): void
    {
        // Khóa ngoại để mặc định NO ACTION giống MF-02: không xóa được công việc đã có lịch sử.
        // Tạo vướng mắc trước vì bảng lịch sử có khóa ngoại trỏ sang nó.
        Schema::create('prj_task_blockers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained('prj_projects');
            $t->foreignId('task_id')->constrained('prj_tasks');
            $t->text('reason');                                         // kẹt vì sao
            $t->foreignId('owner_id')->constrained('users');            // ai phải xử lý
            $t->string('status', 16)->default('open');                  // open = còn kẹt, resolved = đã gỡ
            $t->foreignId('raised_by')->constrained('users');           // ai báo
            $t->timestamp('raised_at')->useCurrent();
            $t->foreignId('resolved_by')->nullable()->constrained('users');
            $t->timestamp('resolved_at')->nullable();
            $t->text('resolution_note')->nullable();
            $t->unsignedInteger('version')->default(1);
            $t->uuid('idempotency_key');
            $t->string('request_hash', 64);
            $t->timestamps();
            $t->unique(['project_id', 'idempotency_key'], 'prj_blk_idem_uq');
            $t->index(['task_id', 'status'], 'prj_blk_task_idx');
            $t->index(['owner_id', 'status'], 'prj_blk_owner_idx');
            $t->index(['project_id', 'status'], 'prj_blk_project_idx');
        });

        Schema::create('prj_task_updates', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained('prj_projects');
            $t->foreignId('task_id')->constrained('prj_tasks');
            $t->unsignedInteger('task_version');                        // version của công việc SAU lần cập nhật này
            $t->string('from_status', 24);
            $t->string('to_status', 24);
            $t->text('note')->nullable();
            $t->string('evidence_ref', 500)->nullable();                // link hoặc mã tài liệu minh chứng
            $t->string('evidence_version', 32)->nullable();
            $t->unsignedInteger('minutes_spent')->nullable();           // số phút tự khai
            $t->date('worked_on')->nullable();
            $t->string('timesheet_ref', 64)->nullable();                // để trống tới khi nối với Timesheets
            $t->foreignId('blocker_id')->nullable()->constrained('prj_task_blockers');
            $t->foreignId('corrects_update_id')->nullable()->constrained('prj_task_updates'); // dòng này sửa giờ cho dòng nào
            $t->foreignId('actor_id')->constrained('users');
            $t->uuid('idempotency_key');
            $t->string('request_hash', 64);
            $t->timestamp('created_at')->useCurrent();                  // không có updated_at vì lịch sử không được sửa
            // Mỗi version chỉ có 1 dòng: lớp chặn cuối khi 2 người lưu cùng lúc
            $t->unique(['task_id', 'task_version'], 'prj_tup_version_uq');
            $t->unique(['project_id', 'idempotency_key'], 'prj_tup_idem_uq');
            $t->index(['task_id', 'created_at'], 'prj_tup_task_time_idx');
            $t->index(['project_id', 'created_at'], 'prj_tup_project_time_idx');
            $t->index('corrects_update_id', 'prj_tup_corrects_idx');
        });
    }

    public function down(): void
    {
        // Chỉ rollback ở máy phát triển. Xóa ngược thứ tự tạo.
        Schema::dropIfExists('prj_task_updates');
        Schema::dropIfExists('prj_task_blockers');
    }
};
