<?php

namespace Modules\Project\Services;

use App\Models\SystemModule;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectMember;

final class ProjectAccess
{
    private const INTERNAL_ROLES = [
        ProjectMember::MEMBER,
        ProjectMember::ACCEPTOR,
    ];

    public function authorizeCreate(User $user): void
    {
        $this->authorizeModule($user);
    }

    public function readableProjects(User $user): Builder
    {
        $this->authorizeModule($user);

        return Project::query()
            ->where('visibility', 'private')
            ->where(function (Builder $query) use ($user) {
                $query->where(function (Builder $draft) use ($user) {
                    $draft->where('created_by', $user->id)
                        ->where('status', Project::DRAFT)
                        ->whereNull('manager_id')
                        ->whereDoesntHave(
                            'members',
                            function (Builder $member) use ($user) {
                                $member->where('user_id', $user->id);
                            }
                        );
                })->orWhereHas(
                    'members',
                    function (Builder $member) use ($user) {
                        $member->where('user_id', $user->id)
                            ->where('status', ProjectMember::ACTIVE)
                            ->whereIn('role', self::INTERNAL_ROLES);
                    }
                );
            });
    }

    public function isActiveMember(
        User $user,
        Project $project
    ): bool {
        $this->authorizeModule($user);

        return $project->members()
            ->where('user_id', $user->id)
            ->where('status', ProjectMember::ACTIVE)
            ->whereIn('role', self::INTERNAL_ROLES)
            ->exists();
    }

    public function authorize(
        User $user,
        string $ability,
        Project $project
    ): void {
        $current = $this->readableProjects($user)
            ->whereKey($project->getKey())
            ->first();

        if (!$current) {
            throw new AuthorizationException(
                'Bạn không có quyền truy cập dự án này.'
            );
        }

        $isManager = $current->manager_id === $user->id
            && $this->isActiveMember($user, $current);

        $isDraftCreator = $current->created_by === $user->id
            && $current->status === Project::DRAFT
            && $current->manager_id === null;

        $canManage = $isManager || $isDraftCreator;

        $allowed = match ($ability) {
            'view' => true,

            'update' => $canManage
                && $current->status === Project::DRAFT,

            'manage_members' => $canManage
                && in_array($current->status, [
                    Project::DRAFT,
                    Project::ACTIVE,
                ], true),

            'start' => $isManager
                && $current->status === Project::DRAFT,

            'view_audit' => $canManage,

            'manage_plan' => $isManager
                && $current->status === Project::ACTIVE,

            default => false,
        };

        if (!$allowed) {
            throw new AuthorizationException(
                'Bạn không có quyền thực hiện thao tác này.'
            );
        }
    }
        /**
     * Kiểm tra quyền để hiển thị chức năng trên giao diện.
     */
    public function can(
        User $user,
        string $ability,
        Project $project
    ): bool {
        try {
            $this->authorize($user, $ability, $project);

            return true;
        } catch (AuthorizationException $exception) {
            return false;
        }
    }

    public function assertActive(Project $project): void
    {
        $status = Project::query()
            ->whereKey($project->getKey())
            ->value('status');

        abort_unless(
            $status === Project::ACTIVE,
            409,
            'Dự án không ở trạng thái đang thực hiện.'
        );
    }

    private function authorizeModule(User $user): void
    {
        $config = require __DIR__.'/../Config/config.php';

        $enabled = SystemModule::query()
            ->where('code', 'Project')
            ->value('enabled');

        abort_unless(
            ($config['enabled'] ?? true)
                && (bool) ($enabled ?? true),
            404
        );

        if (!$user->exists || !$user->can('access Project')) {
            throw new AuthorizationException(
                'Bạn không có quyền truy cập module Project.'
            );
        }
    }
}