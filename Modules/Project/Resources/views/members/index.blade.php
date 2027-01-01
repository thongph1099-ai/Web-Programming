@extends('project::layouts.project')

@section('project-title', 'Thành viên dự án')

@section('project-description', 'Quản lý người tham gia và vai trò trong dự án.')

@section('project-actions')

    @if($canManageMembers)

        <button type="button"
                class="prj-btn"
                id="toggle-member-form"
                aria-expanded="false"
                aria-controls="member-form">

            <svg class="prj-icon"
                 viewBox="0 0 24 24"
                 aria-hidden="true">

                <circle cx="9" cy="7" r="4"/>

                <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>

                <path d="M19 8v6M16 11h6"/>

            </svg>

            Thêm thành viên

        </button>

    @endif

@endsection

@section('project-content')

    {{-- ========== FORM THÊM THÀNH VIÊN ========== --}}

    @if($canManageMembers)

        <div id="member-form"
             class="prj-card"
             style="margin-bottom: 20px;"
             @if(!$errors->any()) hidden @endif>

            <div class="prj-toolbar">

                <div>

                    <h3 class="prj-card-title">
                        Thêm thành viên mới
                    </h3>

                    <p class="prj-card-description">
                        Chọn người dùng và vai trò trong dự án.
                    </p>

                </div>

            </div>

            @if($availableMembers->isNotEmpty())

                <form method="POST"
                      action="{{ route('modules.project.projects.members.store', [
                          'project' => $projectHeader['id']
                      ]) }}">

                    @csrf

                    <input type="hidden"
                           name="expected_version"
                           value="{{ $projectVersion }}">

                    <div class="prj-form-grid">

                        <div class="prj-form-group">

                            <label for="user_id" class="prj-label">

                                Người tham gia

                                <span class="prj-required">*</span>

                            </label>

                            <select name="user_id"
                                    id="user_id"
                                    class="prj-input"
                                    required>

                                <option value="">
                                    Chọn người dùng
                                </option>

                                @foreach($availableMembers as $user)

                                    <option value="{{ $user->id }}"
                                        @selected((string) old('user_id') === (string) $user->id)>

                                        {{ $user->name }}

                                    </option>

                                @endforeach

                            </select>

                            @error('user_id')

                                <span class="prj-field-error">
                                    {{ $message }}
                                </span>

                            @enderror

                        </div>

                        <div class="prj-form-group">

                            <label for="role" class="prj-label">

                                Vai trò

                                <span class="prj-required">*</span>

                            </label>

                            <select name="role"
                                    id="role"
                                    class="prj-input"
                                    required>

                                <option value="member"
                                    @selected(old('role', 'member') === 'member')>

                                    Thành viên

                                </option>

                                <option value="acceptor"
                                    @selected(old('role') === 'acceptor')>

                                    Người nghiệm thu

                                </option>

                                <option value="external"
                                    @selected(old('role') === 'external')>

                                    Cộng tác viên ngoài

                                </option>

                            </select>

                            @error('role')

                                <span class="prj-field-error">
                                    {{ $message }}
                                </span>

                            @enderror

                        </div>

                    </div>

                    <div class="prj-alert prj-info"
                         style="margin-top: 20px;">

                        Cộng tác viên ngoài chỉ được xem công việc
                        được chia sẻ, không được xem toàn bộ dự án.

                    </div>

                    <div class="prj-actions"
                         style="justify-content: flex-end;">

                        <button type="button"
                                id="cancel-member-form"
                                class="prj-btn prj-btn-secondary">

                            Hủy

                        </button>

                        <button type="submit"
                                class="prj-btn">

                            Xác nhận thêm

                        </button>

                    </div>

                </form>

            @else

                <div class="prj-alert prj-info">

                    Hiện không có người dùng phù hợp để thêm
                    vào dự án này.

                </div>

            @endif

        </div>

    @endif

    {{-- ========== DANH SÁCH THÀNH VIÊN ========== --}}

    <div class="prj-card">

        <div class="prj-toolbar">

            <div>

                <h3 class="prj-card-title">
                    Danh sách thành viên
                </h3>

                <p class="prj-card-description">
                    {{ $members->count() }} người đang tham gia dự án.
                </p>

            </div>

        </div>

        <div class="prj-table-wrap">

            <table class="prj-table">

                <thead>

                    <tr>
                        <th>STT</th>
                        <th>Thành viên</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th>Ngày tham gia</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($members as $member)

                        @php
                            $isManager =
                                $member->user_id === $projectHeader['manager_id'];

                            $roleLabels = [
                                'member' => 'Thành viên',
                                'acceptor' => 'Người nghiệm thu',
                                'external' => 'Cộng tác viên ngoài',
                            ];

                            $name = $member->user?->name
                                ?? 'Không xác định';
                        @endphp

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>

                                <div class="prj-person">

                                    <span class="prj-avatar prj-indigo">

                                        {{ mb_strtoupper(mb_substr($name, 0, 1)) }}

                                    </span>

                                    <strong>
                                        {{ $name }}
                                    </strong>

                                </div>

                            </td>

                            <td>

                                @if($isManager)

                                    <span class="prj-badge prj-active">

                                        Chủ trì

                                    </span>

                                @else

                                    {{ $roleLabels[$member->role] ?? 'Không xác định' }}

                                @endif

                            </td>

                            <td>

                                <span class="prj-badge prj-completed">

                                    Đang tham gia

                                </span>

                            </td>

                            <td>

                                {{ $member->created_at?->format('d/m/Y') }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5">

                                <div class="prj-empty">

                                    Dự án chưa có thành viên.

                                </div>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection

@push('scripts')

    <script>
        (() => {
            const toggle = document.getElementById(
                'toggle-member-form'
            );

            const form = document.getElementById(
                'member-form'
            );

            const cancel = document.getElementById(
                'cancel-member-form'
            );

            if (!toggle || !form) {
                return;
            }

            toggle.setAttribute(
                'aria-expanded',
                String(!form.hidden)
            );

            toggle.addEventListener('click', () => {
                form.hidden = !form.hidden;

                toggle.setAttribute(
                    'aria-expanded',
                    String(!form.hidden)
                );
            });

            cancel?.addEventListener('click', () => {
                form.hidden = true;

                toggle.setAttribute('aria-expanded', 'false');

                toggle.focus();
            });
        })();
    </script>

@endpush