<?php

namespace Modules\Project\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use LogicException;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectAuditEntry;
use Modules\Project\Models\ProjectMember;
use Modules\Project\Models\Task;

final class ProjectAudit
{
    private const SUBJECTS = [
        Project::class => [
            'type' => 'project',
            'actions' => [
                'project.created',
                'project.updated',
                'project.manager_changed',
                'project.started',
                'project.closed',
                'project.reopened',
            ],
            'fields' => [
                'code',
                'name',
                'manager_id',
                'status',
                'visibility',
                'start_on',
                'due_on',
                'version',
            ],
        ],

        ProjectMember::class => [
            'type' => 'project_member',
            'actions' => [
                'project.member_added',
                'project.member_changed',
                'project.member_revoked',
            ],
            'fields' => [
                'user_id',
                'role',
                'status',
            ],
        ],

        Task::class => [
            'type' => 'task',

            'actions' => [
                'task.created',
                'task.assigned',
                'task.progress',
            ],

            'fields' => [
                'code',
                'title',
                'parent_id',
                'assignee_id',
                'estimate_minutes',
                'start_on',
                'due_on',
                'priority',
                'is_required',
                'status',
                'version',
            ],
        ],
    ];

    public function record(
        User $actor,
        Project $project,
        string $action,
        Model $subject,
        array $before,
        array $after,
        ?string $reason = null,
        ?string $requestId = null
    ): void {
        $entry = new ProjectAuditEntry();

        $connection = $entry->getConnection();

        if ($connection->transactionLevel() < 1) {
            throw new LogicException(
                'Audit phải được ghi trong transaction.'
            );
        }

        if (
            $project->getConnection() !== $connection
            || $subject->getConnection() !== $connection
        ) {
            throw new LogicException(
                'Dữ liệu và audit phải dùng cùng kết nối.'
            );
        }

        if (!$actor->exists || !$project->exists || !$subject->exists) {
            throw new InvalidArgumentException(
                'Đối tượng audit chưa được lưu.'
            );
        }

        $definition = self::SUBJECTS[$subject::class] ?? null;

        if (!$definition) {
            throw new InvalidArgumentException(
                'Loại đối tượng chưa được hỗ trợ.'
            );
        }

        if (!in_array($action, $definition['actions'], true)) {
            throw new InvalidArgumentException(
                'Hành động audit không hợp lệ.'
            );
        }

        $belongsToProject = $subject instanceof Project
            ? $subject->is($project)
            : $subject->newQuery()
                ->whereKey($subject->getKey())
                ->where('project_id', $project->getKey())
                ->exists();

        if (!$belongsToProject) {
            throw new InvalidArgumentException(
                'Đối tượng không thuộc dự án này.'
            );
        }

        $allowedFields = array_flip($definition['fields']);

        $before = array_intersect_key($before, $allowedFields);
        $after = array_intersect_key($after, $allowedFields);

        foreach ([$before, $after] as $snapshot) {
            foreach ($snapshot as $value) {
                if ($value !== null && !is_scalar($value)) {
                    throw new InvalidArgumentException(
                        'Giá trị audit phải là dữ liệu đơn.'
                    );
                }
            }
        }

        $entry->project_id = $project->getKey();
        $entry->actor_id = $actor->getKey();
        $entry->action = $action;
        $entry->subject_type = $definition['type'];
        $entry->subject_id = $subject->getKey();

        $entry->before_data = $before ?: null;
        $entry->after_data = $after ?: null;

        $entry->reason = $reason;
        $entry->request_id = $requestId;
        $entry->created_at = now();

        $entry->saveOrFail();
    }
}