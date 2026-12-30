<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prj_project_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id');
            $table->foreignId('user_id');

            $table->string('role', 24);
            $table->string('status', 24)->default('active');

            $table->timestamps();

            $table->unique(
                ['project_id', 'user_id'],
                'prj_member_user_uq'
            );

            $table->index(
                ['user_id', 'status'],
                'prj_member_status_idx'
            );

            $table->foreign('project_id', 'prj_member_project_fk')
                ->references('id')
                ->on('prj_projects')
                ->noActionOnDelete();

            $table->foreign('user_id', 'prj_member_user_fk')
                ->references('id')
                ->on('users')
                ->noActionOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prj_project_members');
    }
};