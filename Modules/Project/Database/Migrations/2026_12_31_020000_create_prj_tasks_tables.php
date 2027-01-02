<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// PRJ-MF-02: phải chạy sau migration tạo prj_projects của MF-01.
return new class extends Migration
{
    public function up(): void
    {
        // Khóa ngoại để mặc định NO ACTION: vẫn chặn xóa như restrict, và SQL Server không có từ khóa RESTRICT.
        Schema::create('prj_tasks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained('prj_projects');
            $t->foreignId('parent_id')->nullable()->constrained('prj_tasks');
            $t->string('code', 40);
            $t->string('title', 200);
            $t->text('description')->nullable();
            $t->text('expected_result')->nullable();
            $t->string('source_ref', 200)->nullable();
            $t->unsignedInteger('estimate_minutes')->nullable();
            $t->date('start_on')->nullable();
            $t->date('due_on')->nullable();
            $t->string('priority', 16)->default('normal');
            $t->foreignId('assignee_id')->nullable()->constrained('users');
            // Chưa có khóa ngoại: nối bằng migration mới khi MF-04 có prj_milestones.
            $t->unsignedBigInteger('milestone_id')->nullable();
            $t->boolean('is_required')->default(true);
            $t->string('plan_state', 16)->default('draft');
            $t->string('status', 24)->default('todo');
            $t->unsignedInteger('version')->default(1);
            $t->uuid('idempotency_key');
            $t->foreignId('created_by')->constrained('users');
            $t->timestamps();
            $t->unique(['project_id', 'code'], 'prj_task_code_uq');
            $t->unique(['project_id', 'idempotency_key'], 'prj_task_idem_uq');
            $t->index('parent_id', 'prj_task_parent_idx');
            $t->index(['assignee_id', 'status'], 'prj_task_assignee_idx');
            $t->index(['project_id', 'status'], 'prj_task_project_status_idx');
            $t->index('milestone_id', 'prj_task_milestone_idx');
        });
        // task_id phải chờ depends_on_task_id xong.
        Schema::create('prj_task_dependencies', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained('prj_projects');
            $t->foreignId('task_id')->constrained('prj_tasks');
            $t->foreignId('depends_on_task_id')->constrained('prj_tasks');
            $t->foreignId('created_by')->constrained('users');
            $t->timestamp('created_at')->nullable();
            $t->unique(['task_id', 'depends_on_task_id'], 'prj_dep_pair_uq');
            $t->index('project_id', 'prj_dep_project_idx');
            $t->index('depends_on_task_id', 'prj_dep_on_idx');
        });
    }

    public function down(): void
    {
        // Chỉ rollback ở máy phát triển.
        Schema::dropIfExists('prj_task_dependencies');
        Schema::dropIfExists('prj_tasks');
    }
};
