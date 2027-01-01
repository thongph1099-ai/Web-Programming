<?php

namespace Modules\Project\Services;

use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Project\Models\Project;
use Modules\Project\Models\ProjectMember;

final class ProjectCreationService
{
    public function __construct(
        private ProjectAccess $access,
        private ProjectAudit $audit
    ) {
    }

       /**
     * Lấy danh sách người dùng có thể làm chủ trì.
     */
    public function availableManagers(User $actor): Collection
    {
        $this->access->authorizeCreate($actor);

        $query = User::query();

        if (
            app()->environment('local', 'testing')
            && $actor->hasRole('demo.student.Project')
        ) {
            $query->role('demo.student.Project');
        } else {
            $query->whereKey($actor->getKey());
        }

        return $query
            ->orderBy('name')
            ->get(['id', 'name', 'is_super_admin'])
            ->filter(
                fn (User $user) => $user->can('access Project')
            )
            ->values();
    }

    public function create(User $actor, array $data): Project
    {
        $this->access->authorizeCreate($actor);


        $key = strtolower($data['idempotency_key']);

        $input = [
            'code' => strtoupper(trim($data['code'])),
            'name' => trim($data['name']),
            'objective' => $data['objective'] ?? null,
            'scope' => $data['scope'] ?? null,
            'manager_id' => isset($data['manager_id'])
                ? (int) $data['manager_id']
                : null,
            'start_on' => $data['start_on'] ?? null,
            'due_on' => $data['due_on'] ?? null,
        ];

        $hash = hash(
            'sha256',
            json_encode(
                $input,
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            )
        );

        try {
            return DB::transaction(function () use (
                $actor,
                $input,
                $key,
                $hash
            ) {
                $existing = Project::query()
                    ->where('created_by', $actor->id)
                    ->where('idempotency_key', $key)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    return $this->replay($actor, $existing, $hash);
                }

                if ($input['manager_id'] !== null) {
                    $manager = $this->availableManagers($actor)
                        ->firstWhere('id', $input['manager_id']);

                    if (!$manager) {
                        throw ValidationException::withMessages([
                            'manager_id' => 'Người chủ trì không hợp lệ.',
                        ]);
                    }
                }

                $project = new Project();

                $project->code = $input['code'];
                $project->name = $input['name'];
                $project->objective = $input['objective'];
                $project->scope = $input['scope'];

                $project->created_by = $actor->id;
                $project->manager_id = $input['manager_id'];

                $project->start_on = $input['start_on'];
                $project->due_on = $input['due_on'];

                $project->visibility = 'private';
                $project->status = Project::DRAFT;
                $project->version = 1;

                $project->idempotency_key = $key;
                $project->creation_hash = $hash;

                $project->saveOrFail();

                $requestId = (string) Str::uuid();

                $this->audit->record(
                    $actor,
                    $project,
                    'project.created',
                    $project,
                    [],
                    [
                        'code' => $project->code,
                        'name' => $project->name,
                        'manager_id' => $project->manager_id,
                        'status' => $project->status,
                        'visibility' => $project->visibility,
                        'start_on' => $input['start_on'],
                        'due_on' => $input['due_on'],
                        'version' => $project->version,
                    ],
                    null,
                    $requestId
                );

                if ($project->manager_id !== null) {
                    $member = new ProjectMember();

                    $member->project_id = $project->id;
                    $member->user_id = $project->manager_id;
                    $member->role = ProjectMember::MEMBER;
                    $member->status = ProjectMember::ACTIVE;

                    $member->saveOrFail();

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
                        $requestId
                    );
                }

                return $project;
            }, 3);
        } catch (UniqueConstraintViolationException $exception) {
            $existing = Project::query()
                ->where('created_by', $actor->id)
                ->where('idempotency_key', $key)
                ->first();

            if ($existing) {
                return $this->replay($actor, $existing, $hash);
            }

            if (Project::query()->where('code', $input['code'])->exists()) {
                throw ValidationException::withMessages([
                    'code' => 'Mã dự án không khả dụng. Hãy chọn mã khác.',
                ]);
            }

            throw $exception;
        }
    }

    private function replay(
        User $actor,
        Project $project,
        string $hash
    ): Project {
        $this->access->authorize($actor, 'view', $project);

        abort_unless(
            hash_equals($project->creation_hash, $hash),
            409,
            'Mã yêu cầu đã được sử dụng với dữ liệu khác.'
        );

        return $project;
    }
}