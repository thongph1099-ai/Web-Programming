<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prj_project_audits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id');
            $table->foreignId('actor_id');

            $table->string('action', 100);

            $table->string('subject_type', 50);
            $table->unsignedBigInteger('subject_id');

            $table->json('before_data')->nullable();
            $table->json('after_data')->nullable();

            $table->text('reason')->nullable();
            $table->string('request_id', 100)->nullable();

            $table->timestamp('created_at');

            $table->index(
                ['project_id', 'created_at'],
                'prj_audit_project_idx'
            );

            $table->index(
                ['subject_type', 'subject_id'],
                'prj_audit_subject_idx'
            );

            $table->foreign('project_id', 'prj_audit_project_fk')
                ->references('id')
                ->on('prj_projects')
                ->noActionOnDelete();

            $table->foreign('actor_id', 'prj_audit_actor_fk')
                ->references('id')
                ->on('users')
                ->noActionOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prj_project_audits');
    }
};