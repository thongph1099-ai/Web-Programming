<?php

namespace Modules\Project\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Project\Services\TaskStatus;

// PRJ-MF-03: kiểm tra KIỂU dữ liệu của form "Cập nhật tiến độ" (là số? là ngày? có quá dài?).
// Sai thì Laravel tự quay về form và báo lỗi, controller không chạy.
// Luật nghiệp vụ (được chuyển trạng thái không, đủ minh chứng chưa) nằm ở service.
class UpdateProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Quyền trên từng công việc phải do service kiểm tra, sau khi đã khóa dữ liệu
        return true;
    }

    public function rules(): array
    {
        return [
            // Có cả 'blocked': việc đang bị chặn vẫn được ghi chú, ghi giờ mà giữ nguyên trạng thái
            'to_status' => ['required', 'string', Rule::in(array_keys(TaskStatus::LABELS))],
            'note' => ['nullable', 'string', 'max:5000'],
            'evidence_ref' => ['nullable', 'string', 'max:500'],
            'evidence_version' => ['nullable', 'string', 'max:32'],
            // max là số lớn nhất cột INT chứa được, không phải quy định giờ làm (việc đó của Timesheets)
            'minutes_spent' => ['nullable', 'integer', 'min:1', 'max:2147483647'],
            'worked_on' => ['nullable', 'required_with:minutes_spent', 'date_format:Y-m-d', 'before_or_equal:today'],

            // 2 ô ẩn trong form: chống ghi đè bài của người khác và chống bấm Lưu 2 lần
            'expected_version' => ['required', 'integer', 'min:1'],
            'idempotency_key' => ['required', 'uuid'],
        ];
    }

    // Tên tiếng Việt thay vào chỗ :attribute trong câu báo lỗi
    public function attributes(): array
    {
        return [
            'to_status' => 'trạng thái',
            'note' => 'ghi chú',
            'evidence_ref' => 'minh chứng',
            'evidence_version' => 'phiên bản minh chứng',
            'minutes_spent' => 'số phút',
            'worked_on' => 'ngày làm',
        ];
    }

    public function messages(): array
    {
        $reload = 'Form bị thiếu hoặc sai dữ liệu ẩn. Hãy tải lại trang rồi làm lại.';

        return [
            // Người dùng không nhìn thấy 2 ô ẩn nên chỉ bảo họ tải lại trang
            'expected_version.*' => $reload,
            'idempotency_key.*' => $reload,

            'to_status.in' => 'Trạng thái đã chọn không hợp lệ.',
            'worked_on.required_with' => 'Đã ghi số phút thì phải chọn ngày làm.',
            'worked_on.before_or_equal' => 'Ngày làm không được ở tương lai.',
            'worked_on.date_format' => 'Ngày làm không đúng định dạng.',
            'minutes_spent.min' => 'Số phút phải từ :min trở lên.',
            'minutes_spent.max' => 'Số phút quá lớn.',
            'required' => 'Chưa nhập :attribute.',
            'string' => 'Ô :attribute phải là chữ.',
            'integer' => 'Ô :attribute phải là số nguyên.',
            'max' => 'Ô :attribute dài quá :max ký tự.',
        ];
    }
}
