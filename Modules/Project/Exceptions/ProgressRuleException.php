<?php

namespace Modules\Project\Exceptions;

use Illuminate\Http\Request;
use RuntimeException;

// PRJ-MF-03: lỗi "sai luật", mang theo DANH SÁCH điều kiện còn thiếu.
// Service gặp sai luật thì throw lỗi này, Laravel tự gọi render() để đưa người dùng về form.
class ProgressRuleException extends RuntimeException
{
    /** @param array<int, string> $missing */
    public function __construct(public readonly array $missing)
    {
        parent::__construct(implode(' ', $missing));
    }

    // Người dùng nhập thiếu là chuyện bình thường, không phải lỗi hệ thống: khỏi ghi vào file log
    public function report(): void
    {
    }

    public function render(Request $request)
    {
        // Nơi gọi muốn nhận JSON (ví dụ fetch trong JavaScript)
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Chưa đủ điều kiện.', 'missing' => $this->missing], 422);
        }

        // Quay về form, giữ lại chữ đã gõ, kèm danh sách lỗi
        return back()->withInput()->withErrors($this->missing);
    }
}
