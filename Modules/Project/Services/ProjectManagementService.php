<?php

namespace Modules\Project\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectMember;

final class ProjectManagementService
{
    public function __construct(
        private ProjectAccess $access,
        private ProjectAudit $audit
    ) {
    }

    /**
     * Danh sách người có thể thêm vào dự án.
     */
    public function availableMembers(
        User $actor,
        Project $project
    ): Collection {
        $this->access->authorize(
            $actor,
            'manage_members',
            $project
        );

        /*
         * Phạm vi demo hiện tại của hệ thống ERP.
         * Chưa mở danh sách nhân sự toàn doanh nghiệp.
         */
        if (
            !app()->environment('local', 'testing')
            || !$actor->hasRole('demo.student.Project')
        ) {
            return collect();
        }

        return User::query()
            ->role('demo.student.Project')
            ->where('id', '!=', $actor->id)
            ->whereNotIn(
                'id',
                ProjectMember::query()
                    ->select('user_id')
                    ->where('project_id', $project->id)
            )
            ->orderBy('name')
            ->get(['id', 'name', 'is_super_admin'])
            ->filter(
                fn (User $user) => $user->can('access Project')
            )
            ->values();
    }

    /**
     * Thêm thành viên.
     */
    public function addMember(
        User $actor,
        int $projectId,
        array $data
    ): void {
        DB::transaction(function () use (
            $actor,
            $projectId,
            $data
        ) {
            // Khóa dự án trước khi cập nhật.
            $project = $this->lockProject(
                $actor,
                $projectId
            );

            // Kiểm tra quyền.
            $this->access->authorize(
                $actor,
                'manage_members',
                $project
            );

            // Kiểm tra phiên bản.
            $this->checkVersion(
                $project,
                (int) $data['expected_version']
            );

            $userId = (int) $data['user_id'];

            $role = $data['role'];

            $allowedRoles = [
                ProjectMember::MEMBER,
                ProjectMember::ACCEPTOR,
                ProjectMember::EXTERNAL,
            ];

            if (!in_array($role, $allowedRoles, true)) {
                throw ValidationException::withMessages([
                    'role' => 'Vai trò thành viên không hợp lệ.',
                ]);
            }

            // Chặn thêm trùng thành viên.
            $existing = ProjectMember::query()
                ->where('project_id', $project->id)
                ->where('user_id', $userId)
                ->exists();

            if ($existing) {
                throw ValidationException::withMessages([
                    'user_id' => 'Người dùng đã có trong dự án.',
                ]);
            }

            // Không tin tưởng ID người dùng gửi từ giao diện.
            $candidate = $this->availableMembers(
                $actor,
                $project
            )->firstWhere('id', $userId);

            if (!$candidate) {
                throw ValidationException::withMessages([
                    'user_id' => 'Người dùng không thuộc phạm vi được phép thêm.',
                ]);
            }

            $member = new ProjectMember();

            $member->project_id = $project->id;
            $member->user_id = $userId;
            $member->role = $role;
            $member->status = ProjectMember::ACTIVE;

            $member->saveOrFail();

            // Tăng phiên bản dự án.
            $project->version = $project->version + 1;
            $project->saveOrFail();

            // Ghi lịch sử thêm thành viên.
            $this->audit->record(
                $actor,
                $project,
                'project.member_added',
                $member,
                [],
                [
                    'user_id' => $member->user_id,
                    'role' => $member->role,
                    'status' => $member->status,
                ],
                null,
                (string) Str::uuid()
            );
        }, 3);
    }

    /**
     * Xác nhận bắt đầu dự án.
     */
    public function start(
        User $actor,
        int $projectId,
        int $expectedVersion
    ): void {
        DB::transaction(function () use (
            $actor,
            $projectId,
            $expectedVersion
        ) {
            $project = $this->lockProject(
                $actor,
                $projectId
            );

            $this->checkVersion(
                $project,
                $expectedVersion
            );

            $this->access->authorize(
                $actor,
                'start',
                $project
            );

            if ($project->status !== Project::DRAFT) {
                throw ValidationException::withMessages([
                    'status' => 'Chỉ dự án nháp mới được bắt đầu.',
                ]);
            }

            if (!$project->manager_id) {
                throw ValidationException::withMessages([
                    'manager_id' => 'Dự án chưa có người chủ trì.',
                ]);
            }

            if (!$this->access->isActiveMember($actor, $project)) {
                throw ValidationException::withMessages([
                    'manager_id' => 'Chủ trì chưa có tư cách thành viên hợp lệ.',
                ]);
            }

            $errors = [];

            if (blank($project->objective)) {
                $errors['objective'] = 'Dự án chưa có mục tiêu.';
            }

            if (blank($project->scope)) {
                $errors['scope'] = 'Dự án chưa có phạm vi thực hiện.';
            }

            if (!$project->due_on) {
                $errors['due_on'] = 'Dự án chưa có thời hạn.';
            }

            if (
                $project->start_on
                && $project->due_on
                && $project->due_on->lt($project->start_on)
            ) {
                $errors['due_on'] =
                    'Thời hạn không được trước ngày bắt đầu.';
            }

            if ($errors) {
                throw ValidationException::withMessages($errors);
            }

            $before = [
                'status' => $project->status,
                'version' => $project->version,
            ];

            $project->status = Project::ACTIVE;
            $project->version = $project->version + 1;

            $project->saveOrFail();

            $this->audit->record(
                $actor,
                $project,
                'project.started',
                $project,
                $before,
                [
                    'status' => $project->status,
                    'version' => $project->version,
                ],
                'Chủ trì xác nhận bắt đầu dự án.',
                (string) Str::uuid()
            );
        }, 3);
    }

    /**
     * Khóa bản ghi dự án trong transaction.
     */
    private function lockProject(
        User $actor,
        int $projectId
    ): Project {
        $project = Project::query()
            ->whereKey($projectId)
            ->lockForUpdate()
            ->firstOrFail();

        $this->access->authorize(
            $actor,
            'view',
            $project
        );

        return $project;
    }

    /**
     * Chống ghi đè khi nhiều người cùng cập nhật.
     */
    private function checkVersion(
        Project $project,
        int $expectedVersion
    ): void {
        abort_if(
            $project->version !== $expectedVersion,
            409,
            'Dự án đã được cập nhật. Vui lòng tải lại trang.'
        );
    }
}