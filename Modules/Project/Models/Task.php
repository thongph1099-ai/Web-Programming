<?php

namespace Modules\Project\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'prj_tasks';
    protected $guarded = ['id'];
    protected function casts(): array
    {
        return [
            'start_on' => 'date', 'due_on' => 'date', 'is_required' => 'boolean',
            'estimate_minutes' => 'integer', 'version' => 'integer',
            'parent_id' => 'integer', 'assignee_id' => 'integer',
        ];
    }
    public function project() { return $this->belongsTo(Project::class, 'project_id'); }
    public function parent() { return $this->belongsTo(self::class, 'parent_id'); }
    public function children() { return $this->hasMany(self::class, 'parent_id'); }
    public function assignee() { return $this->belongsTo(User::class, 'assignee_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    // Các dòng phụ thuộc cho biết công việc này phải chờ việc nào.
    public function dependencies() { return $this->hasMany(TaskDependency::class, 'task_id'); }
}
