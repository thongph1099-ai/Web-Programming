<?php

namespace Modules\Project\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $table = 'prj_projects';

    public const DRAFT = 'draft';
    public const ACTIVE = 'active';
    public const PAUSED = 'paused';
    public const COMPLETED = 'completed';
    public const CANCELLED = 'cancelled';

    protected $fillable = [
        'code',
        'name',
        'objective',
        'scope',
        'start_on',
        'due_on',
        'reference_budget',
        'currency',
    ];

    protected function casts(): array
    {
        return [
            'created_by' => 'integer',
            'manager_id' => 'integer',
            'start_on' => 'date',
            'due_on' => 'date',
            'reference_budget' => 'decimal:4',
            'version' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class, 'project_id');
    }

    public function audits(): HasMany
    {
        return $this->hasMany(ProjectAuditEntry::class, 'project_id');
    }
}