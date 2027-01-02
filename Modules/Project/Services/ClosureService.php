<?php

namespace Modules\Project\Services;

class ClosureService
{
    /** Quy tắc điều kiện đóng. Đầu vào sẽ do MF-02, MF-04 và các phân hệ ngoài cung cấp. */
    public function conditions(array $data): array
    {
        $required = count(array_filter($data['open_tasks'], fn ($t) => $t['is_required']));

        return [
            $this->condition('Không còn việc bắt buộc đang mở', $required, 'việc bắt buộc còn mở'),
            $this->condition('Mọi mốc đã được chấp nhận', $data['pending_milestones'], 'mốc chưa được chấp nhận'),
            $this->condition('Giờ công đã duyệt hết', $data['pending_minutes'], 'phút chờ duyệt'),
            $this->condition('Hóa đơn đã được xác nhận', $data['unconfirmed_invoices'], 'hóa đơn chờ xác nhận'),
        ];
    }

    public function canClose(array $data): bool
    {
        return ! in_array(false, array_column($this->conditions($data), 'passed'), true);
    }

    /** DỮ LIỆU GIẢ để phát triển và test hợp đồng. Chưa tích hợp thật. */
    public function fixture(string $state = 'blocked'): array
    {
        $ready = $state === 'ready';

        return [
            'open_tasks' => $ready ? [
                ['code' => '3.2', 'title' => 'Viết hướng dẫn sử dụng', 'assignee' => 'Nguyễn Thanh Tuấn', 'due_on' => '28/03/2027', 'is_required' => false, 'blocker' => null],
            ] : [
                ['code' => '2.1', 'title' => 'Tích hợp thanh toán', 'assignee' => 'Nguyễn Gia Hiếu', 'due_on' => '15/03/2027', 'is_required' => true, 'blocker' => 'Chờ tài khoản cổng thanh toán'],
                ['code' => '2.4', 'title' => 'Kiểm thử đặt hàng', 'assignee' => 'Phạm Hoàng Thông', 'due_on' => '20/03/2027', 'is_required' => true, 'blocker' => null],
            ],
            'pending_milestones' => $ready ? 0 : 1,
            'pending_minutes' => 0,
            'unconfirmed_invoices' => $ready ? 0 : 1,
        ];
    }

    private function condition(string $label, int $remaining, string $unit): array
    {
        return [
            'label' => $label,
            'passed' => $remaining === 0,
            'detail' => $remaining === 0 ? 'Đã đủ' : "$remaining $unit",
        ];
    }
}