<?php

namespace Modules\Project\Services;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Modules\Project\Models\Project;
use Modules\Project\Models\Task;

// PRJ-MF-03: trả lời câu "người này có được cập nhật công việc này không?".
// Ẩn nút trên trang là chưa đủ, vì vẫn gửi thẳng tới đường dẫn được.
final class TaskProgressAccess
{
    public function __construct(private ProjectAccess $projects) {}

    public function isManager(User $user, Project $project): bool
    {
        return $project->manager_id === $user->id && $this->projects->isActiveMember($user, $project);
    }

    // Cập nhật trạng thái, ghi giờ: chủ trì hoặc người đang nhận việc, và phải còn trong dự án
    public function canWork(User $user, Project $project, Task $task): bool
    {
        return in_array($user->id, [$project->manager_id, $task->assignee_id], true)
            && $this->projects->isActiveMember($user, $project);
    }

    // Không đủ quyền thì Laravel trả lỗi 403
    public function ensure(bool $allowed, string $message): void
    {
        if (! $allowed) {
            throw new AuthorizationException($message);
        }
    }
}
