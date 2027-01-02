@extends('project::layouts.project')

@section('project-title', $task->code.' '.$task->title)
@section('project-description', 'Cập nhật tiến độ và lịch sử của công việc.')

@section('project-actions')
    <a class="prj-btn prj-btn-secondary" href="{{ route('modules.project.progress.index', $projectHeader['id']) }}">Về danh sách tiến độ</a>
@endsection

@section('project-content')
    {{-- PHẦN 1: thông tin --}}
    <div class="prj-card" style="margin-bottom: 20px;">
        <p><span class="prj-badge {{ $colors[$task->status] }}">{{ $labels[$task->status] }}</span></p>
        <p><strong>Người nhận:</strong> {{ $task->assignee?->name ?? 'Chưa giao' }}</p>
        <p><strong>Hạn:</strong> {{ $task->due_on?->format('d/m/Y') ?? 'Chưa đặt' }}</p>
        <p><strong>Đã ghi:</strong> {{ $minutes }} phút (tự khai), ước lượng {{ $task->estimate_minutes ? $task->estimate_minutes.' phút' : 'chưa có' }}</p>
        <p><strong>Kết quả mong đợi:</strong> {{ $task->expected_result ?: 'Chưa có' }}</p>
    </div>

    @if($waiting)
        <div class="prj-alert prj-warning">Đang chờ công việc đứng trước xong: {{ implode(', ', $waiting) }}</div>
    @endif
    @if($task->plan_state !== 'published')
        <div class="prj-alert prj-info">Kế hoạch của công việc này chưa được chốt nên chưa cập nhật tiến độ được.</div>
    @endif

    {{-- PHẦN 2: form cập nhật --}}
    @if($canUpdate)
        <div class="prj-card" style="margin-bottom: 20px;">
            <h3 class="prj-card-title">Cập nhật tiến độ</h3>
            <form method="POST" action="{{ route('modules.project.progress.update', [$projectHeader['id'], $task->id]) }}" style="margin-top: 16px;">
                @csrf
                {{-- Để phát hiện người khác vừa sửa trước, và để bấm Lưu 2 lần không ghi 2 dòng --}}
                <input type="hidden" name="expected_version" value="{{ $task->version }}">
                <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">
                <div class="prj-form-grid">
                    <div class="prj-form-group prj-form-full">
                        <label class="prj-label" for="to_status">Trạng thái</label>
                        <select class="prj-input" id="to_status" name="to_status">
                            <option value="{{ $task->status }}">Giữ nguyên ({{ $labels[$task->status] }})</option>
                            @foreach($nextStatuses as $next)
                                <option value="{{ $next }}" @selected(old('to_status') === $next)>{{ $labels[$next] }}</option>
                            @endforeach
                        </select>
                        @error('to_status') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    {{-- old('...') = chữ đã gõ lần trước, để báo lỗi xong không phải gõ lại --}}
                    <div class="prj-form-group">
                        <label class="prj-label" for="evidence_ref">Minh chứng (link hoặc mã tài liệu)</label>
                        <input class="prj-input" id="evidence_ref" name="evidence_ref" maxlength="500" value="{{ old('evidence_ref') }}">
                        @error('evidence_ref') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group">
                        <label class="prj-label" for="evidence_version">Phiên bản minh chứng</label>
                        <input class="prj-input" id="evidence_version" name="evidence_version" maxlength="32" value="{{ old('evidence_version') }}">
                        @error('evidence_version') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group">
                        <label class="prj-label" for="minutes_spent">Số phút đã làm</label>
                        <input class="prj-input" type="number" min="1" id="minutes_spent" name="minutes_spent" value="{{ old('minutes_spent') }}">
                        @error('minutes_spent') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group">
                        <label class="prj-label" for="worked_on">Ngày làm</label>
                        <input class="prj-input" type="date" id="worked_on" name="worked_on" max="{{ today()->toDateString() }}" value="{{ old('worked_on', today()->toDateString()) }}">
                        @error('worked_on') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group prj-form-full">
                        <label class="prj-label" for="note">Ghi chú (bắt buộc khi trả lại hoặc mở lại)</label>
                        <textarea class="prj-input" id="note" name="note" rows="3" maxlength="5000">{{ old('note') }}</textarea>
                        @error('note') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="prj-actions" style="justify-content: flex-end;">
                    <button class="prj-btn">Lưu cập nhật</button>
                </div>
            </form>
        </div>
    @endif

    {{-- PHẦN 3: lịch sử, mới nhất ở trên --}}
    <div class="prj-card">
        <h3 class="prj-card-title">Lịch sử</h3>
        <div class="prj-table-wrap">
            <table class="prj-table">
                <thead>
                    <tr>
                        <th scope="col">Lúc</th>
                        <th scope="col">Người cập nhật</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Giờ làm</th>
                        <th scope="col">Minh chứng</th>
                        <th scope="col">Ghi chú</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($updates as $update)
                        <tr>
                            <td>{{ $update->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $update->actor->name }}</td>
                            <td>
                                {{ $labels[$update->from_status] }}
                                @if($update->from_status !== $update->to_status) → {{ $labels[$update->to_status] }} @endif
                            </td>
                            <td>
                                @if($update->minutes_spent !== null)
                                    {{ $update->minutes_spent }} phút<br><small>{{ $update->worked_on?->format('d/m/Y') }}</small>
                                @else
                                    —
                                @endif
                            </td>
                            {{-- Chỉ in chữ, không tự biến thành link vì có thể là link độc hại --}}
                            <td>{{ $update->evidence_ref ?? '—' }} @if($update->evidence_version) <small>({{ $update->evidence_version }})</small> @endif</td>
                            <td>{{ $update->note ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="prj-empty">Chưa có cập nhật nào.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $updates->links('pagination::simple-bootstrap-4') }}
    </div>
@endsection
