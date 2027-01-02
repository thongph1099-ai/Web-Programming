<?php

namespace Modules\Project\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

// PRJ-MF-03: đại diện cho bảng prj_task_updates (lịch sử tiến độ), mỗi lần cập nhật là 1 dòng.
// Ví dụ: TaskUpdate::where('task_id', 5)->get()
//      = SELECT * FROM prj_task_updates WHERE task_id = 5
class TaskUpdate extends Model
{
    protected $table = 'prj_task_updates';

    // Bảng này không có cột updated_at vì lịch sử không được sửa
    public const UPDATED_AT = null;

    // Các cột được phép ghi bằng TaskUpdate::create([...])
    protected $fillable = [
        'project_id',
        'task_id',
        'task_version',
        'from_status',
        'to_status',
        'note',
        'evidence_ref',
        'evidence_version',
        'minutes_spent',
        'worked_on',
        'timesheet_ref',
        'blocker_id',
        'corrects_update_id',
        'actor_id',
        'idempotency_key',
        'request_hash',
    ];

    // Tự đổi kiểu khi đọc ra, ví dụ worked_on thành đối tượng ngày để gọi ->format('d/m/Y')
    protected function casts(): array
    {
        return [
            'project_id' => 'integer',
            'task_id' => 'integer',
            'task_version' => 'integer',
            'minutes_spent' => 'integer',
            'worked_on' => 'date',
            'blocker_id' => 'integer',
            'corrects_update_id' => 'integer',
            'actor_id' => 'integer',
        ];
    }

    // Lịch sử chỉ được thêm. Lỡ gọi $update->save() để sửa hoặc $update->delete() thì báo lỗi ngay.
    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Lịch sử tiến độ không được sửa, hãy thêm dòng đính chính.'));
        static::deleting(fn () => throw new LogicException('Lịch sử tiến độ không được xóa.'));
    }

    // Người thực hiện: $update->actor->name
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
