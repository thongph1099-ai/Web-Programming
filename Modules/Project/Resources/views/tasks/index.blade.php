@extends('project::layouts.project')

@section('project-title', 'Công việc')
@section('project-description', 'Cây công việc và người thực hiện.')

@section('project-content')
    @if($canManage)
        <details class="prj-card" style="margin-bottom: 20px;" @if($errors->any()) open @endif>
            <summary class="prj-card-title" style="cursor: pointer;">+ Thêm công việc</summary>
            <form method="POST" action="{{ route('modules.project.tasks.store', $projectHeader['id']) }}" style="margin-top: 16px;">
                @csrf
                <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">
                <div class="prj-form-grid">
                    <div class="prj-form-group prj-form-full">
                        <label class="prj-label" for="title">Tên công việc <span class="prj-required">*</span></label>
                        <input class="prj-input" id="title" name="title" maxlength="200" value="{{ old('title') }}" required>
                        @error('title') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group">
                        <label class="prj-label" for="parent_id">Thuộc công việc</label>
                        <select class="prj-input" id="parent_id" name="parent_id">
                            <option value="">Không có (việc cấp 1)</option>
                            @foreach($tasks as $task)
                                <option value="{{ $task->id }}" @selected((string) old('parent_id') === (string) $task->id)>{{ $task->code }} {{ $task->title }}</option>
                            @endforeach
                        </select>
                        @error('parent_id') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group">
                        <label class="prj-label" for="assignee_id">Người nhận</label>
                        <select class="prj-input" id="assignee_id" name="assignee_id">
                            <option value="">Chưa giao</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" @selected((string) old('assignee_id') === (string) $member->id)>{{ $member->name }}</option>
                            @endforeach
                        </select>
                        @error('assignee_id') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group">
                        <label class="prj-label" for="start_on">Ngày bắt đầu</label>
                        <input class="prj-input" type="date" id="start_on" name="start_on" value="{{ old('start_on') }}">
                        @error('start_on') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group">
                        <label class="prj-label" for="due_on">Hạn</label>
                        <input class="prj-input" type="date" id="due_on" name="due_on" value="{{ old('due_on') }}">
                        @error('due_on') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group">
                        <label class="prj-label" for="estimate_minutes">Ước lượng (phút)</label>
                        <input class="prj-input" type="number" min="1" id="estimate_minutes" name="estimate_minutes" value="{{ old('estimate_minutes') }}">
                        @error('estimate_minutes') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group">
                        <label class="prj-label" for="priority">Ưu tiên</label>
                        <select class="prj-input" id="priority" name="priority">
                            @foreach($priorities as $value => $label)
                                <option value="{{ $value }}" @selected(old('priority', 'normal') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('priority') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group prj-form-full">
                        <label class="prj-label" for="expected_result">Kết quả mong đợi</label>
                        <textarea class="prj-input" id="expected_result" name="expected_result" rows="2" maxlength="5000">{{ old('expected_result') }}</textarea>
                        @error('expected_result') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group prj-form-full">
                        <label class="prj-label" for="description">Mô tả</label>
                        <textarea class="prj-input" id="description" name="description" rows="2" maxlength="5000">{{ old('description') }}</textarea>
                        @error('description') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group prj-form-full">
                        <label class="prj-label" for="source_ref">Yêu cầu liên quan</label>
                        <input class="prj-input" id="source_ref" name="source_ref" maxlength="200" value="{{ old('source_ref') }}">
                        @error('source_ref') <span class="prj-field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="prj-form-group prj-form-full">
                        <input type="hidden" name="is_required" value="0">
                        <label><input type="checkbox" name="is_required" value="1" @checked(old('is_required', '1') === '1')> Việc bắt buộc</label>
                    </div>
                </div>
                <div class="prj-actions" style="justify-content: flex-end;">
                    <button class="prj-btn">Tạo công việc</button>
                </div>
            </form>
        </details>
    @elseif($projectHeader['status'] !== 'active')
        <div class="prj-alert prj-info">Chỉ lập kế hoạch được khi dự án đang thực hiện.</div>
    @endif

    <div class="prj-card">
        <div class="prj-table-wrap">
            <table class="prj-table">
                <thead>
                    <tr>
                        <th scope="col">Công việc</th>
                        <th scope="col">Người nhận</th>
                        <th scope="col">Bắt đầu</th>
                        <th scope="col">Hạn</th>
                        <th scope="col">Ước lượng</th>
                        <th scope="col">Ưu tiên</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td style="padding-left: {{ 16 + 24 * substr_count($task->code, '.') }}px;">
                                <span class="prj-code">{{ $task->code }}</span> <strong>{{ $task->title }}</strong>
                                @unless($task->is_required) <small>(không bắt buộc)</small> @endunless
                                @if($task->expected_result) <br><small>Kết quả: {{ $task->expected_result }}</small> @endif
                                @if($task->description) <br><small>{{ $task->description }}</small> @endif
                                @if($task->source_ref) <br><small>Yêu cầu: {{ $task->source_ref }}</small> @endif
                            </td>
                            <td>
                                @if($canManage && $task->plan_state === 'draft')
                                    <form method="POST" action="{{ route('modules.project.tasks.assign', [$projectHeader['id'], $task->id]) }}" class="prj-actions">
                                        @csrf
                                        <input type="hidden" name="expected_version" value="{{ $task->version }}">
                                        <select class="prj-input" name="assignee_id" aria-label="Người nhận {{ $task->code }}">
                                            <option value="">Chưa giao</option>
                                            {{-- Người nhận cũ đã rời dự án vẫn phải hiện ra, không tự thành "Chưa giao". --}}
                                            @if($task->assignee && !$members->contains('id', $task->assignee_id))
                                                <option value="{{ $task->assignee_id }}" selected>{{ $task->assignee->name }} (đã rời dự án)</option>
                                            @endif
                                            @foreach($members as $member)
                                                <option value="{{ $member->id }}" @selected($task->assignee_id === $member->id)>{{ $member->name }}</option>
                                            @endforeach
                                        </select>
                                        <button class="prj-btn prj-btn-secondary prj-btn-sm">Giao</button>
                                    </form>
                                @else
                                    {{ $task->assignee?->name ?? 'Chưa giao' }}
                                @endif
                            </td>
                            <td>{{ $task->start_on?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ $task->due_on?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ $task->estimate_minutes ? $task->estimate_minutes.' phút' : '—' }}</td>
                            <td>{{ $priorities[$task->priority] ?? $task->priority }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="prj-empty">Dự án chưa có công việc.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
