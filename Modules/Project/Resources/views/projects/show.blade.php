@extends('project::layouts.project')

@section('project-title', 'Tổng quan dự án')

@section('project-description', 'Thông tin và phạm vi thực hiện dự án.')

@section('project-actions')

    @if($canStart)

        <button type="button"
                class="prj-btn prj-btn-success"
                id="show-start-project">

            <svg class="prj-icon"
                 viewBox="0 0 24 24"
                 aria-hidden="true">

                <circle cx="12" cy="12" r="9"/>

                <path d="m10 8 6 4-6 4Z"/>

            </svg>

            Bắt đầu dự án

        </button>

    @endif

@endsection

@section('project-content')
    @if($canStart)

        <div class="prj-card"
             id="start-project-form"
             style="margin-bottom: 20px;"
             @if(!$errors->any()) hidden @endif>

            <h3 class="prj-card-title">

                Xác nhận bắt đầu dự án

            </h3>

            <p class="prj-card-description">

                Sau khi xác nhận, dự án sẽ chuyển sang trạng thái
                Đang thực hiện và cho phép lập kế hoạch công việc.

            </p>

            <form method="POST"
                  action="{{ route('modules.project.projects.start', [
                      'project' => $projectHeader['id']
                  ]) }}">

                @csrf

                <input type="hidden"
                       name="expected_version"
                       value="{{ $projectVersion }}">

                <div class="prj-alert prj-info"
                     style="margin-top: 18px;">

                    <label>

                        <input type="checkbox"
                               name="confirmed"
                               value="1"
                               required>

                        Tôi xác nhận đã kiểm tra thông tin,
                        phạm vi thực hiện và người phụ trách dự án.

                    </label>

                </div>

                <div class="prj-actions"
                     style="justify-content: flex-end;">

                    <button type="button"
                            class="prj-btn prj-btn-secondary"
                            id="cancel-start-project">

                        Quay lại

                    </button>

                    <button type="submit"
                            class="prj-btn prj-btn-success">

                        Xác nhận bắt đầu

                    </button>

                </div>

            </form>

        </div>

    @endif

    <div class="prj-detail-grid">

        {{-- ========== THÔNG TIN DỰ ÁN ========== --}}

        <div class="prj-card">

            <h3 class="prj-card-title">
                Thông tin dự án
            </h3>

            <div class="prj-detail-row">

                <span class="prj-detail-label">
                    Mã dự án
                </span>

                <span class="prj-code">
                    {{ $projectHeader['code'] }}
                </span>

            </div>

            <div class="prj-detail-row">

                <span class="prj-detail-label">
                    Tên dự án
                </span>

                <span class="prj-detail-value">
                    {{ $projectHeader['name'] }}
                </span>

            </div>

            <div class="prj-detail-row">

                <span class="prj-detail-label">
                    Mục tiêu
                </span>

                <span class="prj-detail-value">
                    {{ $projectHeader['objective'] }}
                </span>

            </div>

            <div class="prj-detail-row">

                <span class="prj-detail-label">
                    Phạm vi công việc
                </span>

                <span class="prj-detail-value">
                    {{ $projectHeader['scope'] }}
                </span>

            </div>

            <div class="prj-detail-row">

                <span class="prj-detail-label">
                    Ngày bắt đầu
                </span>

                <span class="prj-detail-value">
                    {{ $projectHeader['start_on'] }}
                </span>

            </div>

            <div class="prj-detail-row">

                <span class="prj-detail-label">
                    Thời hạn
                </span>

                <span class="prj-detail-value">
                    {{ $projectHeader['deadline'] }}
                </span>

            </div>

            <div class="prj-detail-row">

                <span class="prj-detail-label">
                    Phạm vi truy cập
                </span>

                <span class="prj-detail-value">
                    Riêng tư
                </span>

            </div>

        </div>

        {{-- ========== NGƯỜI CHỦ TRÌ ========== --}}

        <div class="prj-card">

            <h3 class="prj-card-title">
                Người chủ trì
            </h3>

            @if($projectHeader['manager_id'] !== null)

                <div class="prj-member">

                    <span class="prj-avatar prj-indigo">
                        {{ $projectHeader['avatar'] }}
                    </span>

                    <div>

                        <p class="prj-member-name">
                            {{ $projectHeader['manager'] }}
                        </p>

                        <p class="prj-member-role">
                            Chủ trì dự án
                        </p>

                    </div>

                </div>

            @else

                <div class="prj-alert prj-warning"
                     style="margin-top: 16px; margin-bottom: 0;">

                    Dự án chưa có người chủ trì.
                    Cần phân công trước khi bắt đầu thực hiện.

                </div>

            @endif

            <hr class="prj-divider">

            <h3 class="prj-card-title">
                Trạng thái dự án
            </h3>

            <div style="margin-top: 14px;">

                <span class="prj-badge prj-{{ $projectHeader['status'] }}">

                    {{ $projectHeader['label'] }}

                </span>

            </div>

            @if($projectHeader['status'] === 'draft')

                <p class="prj-card-description"
                   style="margin-top: 12px;">

                    Dự án đang trong giai đoạn thiết lập
                    thông tin ban đầu.

                </p>

            @endif

        </div>

    </div>

@endsection
@push('scripts')

    <script>
        (() => {
            const button = document.getElementById(
                'show-start-project'
            );

            const form = document.getElementById(
                'start-project-form'
            );

            const cancel = document.getElementById(
                'cancel-start-project'
            );

            if (!button || !form) {
                return;
            }

            button.addEventListener('click', () => {
                form.hidden = !form.hidden;

                if (!form.hidden) {
                    form.querySelector(
                        '[name="confirmed"]'
                    )?.focus();
                }
            });

            cancel?.addEventListener('click', () => {
                form.hidden = true;
                button.focus();
            });
        })();
    </script>

@endpush