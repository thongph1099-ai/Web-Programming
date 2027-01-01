<?php

namespace Modules\Project\Models;

use Illuminate\Database\Eloquent\Model;

class TaskDependency extends Model
{
    public const UPDATED_AT = null;
    protected $table = 'prj_task_dependencies';
    protected $guarded = ['id'];
    public function task() { return $this->belongsTo(Task::class, 'task_id'); }
    public function dependsOn() { return $this->belongsTo(Task::class, 'depends_on_task_id'); }
}
