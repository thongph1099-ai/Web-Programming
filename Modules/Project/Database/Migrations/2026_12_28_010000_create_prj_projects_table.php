<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prj_projects', function (Blueprint $table) {
            $table->id();

            $table->string('code', 50);
            $table->string('name', 255);

            $table->text('objective')->nullable();
            $table->text('scope')->nullable();

            $table->foreignId('created_by');
            $table->foreignId('manager_id')->nullable();

            $table->date('start_on')->nullable();
            $table->date('due_on')->nullable();

            $table->decimal('reference_budget', 19, 4)->nullable();
            $table->string('currency', 3)->nullable();

            $table->string('visibility', 24)->default('private');
            $table->string('status', 24)->default('draft');

            $table->unsignedInteger('version')->default(1);

            $table->uuid('idempotency_key');
            $table->string('creation_hash', 64);

            $table->timestamps();

            $table->unique('code', 'prj_project_code_uq');

            $table->unique(
                ['created_by', 'idempotency_key'],
                'prj_project_idem_uq'
            );

            $table->index(
                ['manager_id', 'status'],
                'prj_project_manager_idx'
            );

            $table->foreign('created_by', 'prj_project_creator_fk')
                ->references('id')
                ->on('users')
                ->noActionOnDelete();

            $table->foreign('manager_id', 'prj_project_manager_fk')
                ->references('id')
                ->on('users')
                ->noActionOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prj_projects');
    }
};
