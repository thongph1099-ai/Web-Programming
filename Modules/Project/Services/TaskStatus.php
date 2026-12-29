<?php

namespace Modules\Project\Services;

// PRJ-MF-03: danh sách trạng thái công việc và đường đi được phép giữa chúng.
final class TaskStatus
{
    public const TODO = 'todo';
    public const IN_PROGRESS = 'in_progress';
    public const REVIEW = 'review';
    public const DONE = 'done';
    public const BLOCKED = 'blocked';

    // Chữ hiện ra cho người dùng
    public const LABELS = [
        self::TODO => 'Chờ làm',
        self::IN_PROGRESS => 'Đang làm',
        self::REVIEW => 'Chờ kiểm tra',
        self::DONE => 'Hoàn tất',
        self::BLOCKED => 'Bị chặn',
    ];

    // Từ trạng thái bên trái được chuyển sang các trạng thái bên phải.
    // BLOCKED để trống: vào/ra trạng thái này chỉ qua báo và gỡ vướng mắc.
    public const NEXT = [
        self::TODO => [self::IN_PROGRESS],
        self::IN_PROGRESS => [self::REVIEW],
        self::REVIEW => [self::DONE, self::IN_PROGRESS],
        self::DONE => [self::IN_PROGRESS],
        self::BLOCKED => [],
    ];

    public static function canMove(string $from, string $to): bool
    {
        return in_array($to, self::NEXT[$from] ?? [], true);
    }

    // Các bước chỉ chủ trì được bấm: xác nhận xong, trả lại, mở lại
    public static function managerOnly(string $from, string $to): bool
    {
        return $from !== $to && in_array($from, [self::REVIEW, self::DONE], true);
    }
}
