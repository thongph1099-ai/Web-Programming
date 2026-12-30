@extends('project::layouts.project')

@section('project-title', 'Tổng quan dự án')

@section('project-description', 'Thông tin và phạm vi thực hiện dự án.')

@section('project-content')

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