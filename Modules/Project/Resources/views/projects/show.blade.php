@extends('project::layouts.project')

@section('project-title')

    {{ $projectTabs[$activeTab]['label'] }}

@endsection

@section('project-actions')

    @if($activeTab === 'overview')

        <button type="button"
                class="prj-btn"
                disabled>

            Chỉnh sửa dự án

        </button>

    @elseif($activeTab === 'members')

        <button type="button"
                class="prj-btn"
                disabled>

            + Thêm thành viên

        </button>

    @endif

@endsection

@section('project-content')

    {{-- ========== TỔNG QUAN MF-01 ========== --}}

    @if($activeTab === 'overview')

        <div class="prj-detail-grid">

            {{-- Thông tin dự án --}}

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
                        Người chủ trì
                    </span>

                    <span class="prj-detail-value">
                        {{ $projectHeader['manager'] }}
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

            {{-- Thành viên --}}

            <div class="prj-card">

                <div class="prj-toolbar">

                    <h3 class="prj-card-title">
                        Thành viên
                    </h3>

                    <a href="{{ $projectTabs['members']['url'] }}">
                        Xem tất cả
                    </a>

                </div>

                <div class="prj-member">

                    <span class="prj-avatar {{ $projectHeader['color'] }}">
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

            </div>

        </div>

        {{-- Mốc bàn giao và tài liệu --}}

        <div class="prj-detail-grid" style="margin-top: 20px;">

            <div class="prj-card">

                <div class="prj-toolbar">

                    <h3 class="prj-card-title">
                        Mốc bàn giao
                    </h3>

                    <a href="{{ $projectTabs['milestones']['url'] }}">
                        Xem chi tiết
                    </a>

                </div>

                <p class="prj-card-description">
                    Chưa có dữ liệu mốc bàn giao trong bản xem thử.
                </p>

            </div>

            <div class="prj-card">

                <h3 class="prj-card-title">
                    Tài liệu nền
                </h3>

                <p class="prj-card-description">
                    Chưa có tài liệu trong bản xem thử.
                </p>

            </div>

        </div>

    {{-- ========== THÀNH VIÊN MF-01 ========== --}}

    @elseif($activeTab === 'members')

        <div class="prj-card">

            <div class="prj-table-wrap">

                <table class="prj-table">

                    <thead>
                        <tr>
                            <th scope="col">Thành viên</th>
                            <th scope="col">Vai trò</th>
                            <th scope="col">Trạng thái</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>

                            <td>

                                <div class="prj-person">

                                    <span class="prj-avatar {{ $projectHeader['color'] }}">
                                        {{ $projectHeader['avatar'] }}
                                    </span>

                                    <strong>
                                        {{ $projectHeader['manager'] }}
                                    </strong>

                                </div>

                            </td>

                            <td>Chủ trì dự án</td>

                            <td>

                                <span class="prj-badge prj-completed">
                                    Đang tham gia
                                </span>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    {{-- ========== NGHIỆM THU MF-04 ========== --}}

    @elseif($activeTab === 'milestones')

        @include('project::milestones.panel')

    {{-- ========== CÁC CHỨC NĂNG CÒN LẠI ========== --}}

    @else

        @php
            $previewDescriptions = [
                'tasks' => 'Quản lý cây công việc, phân công, thời hạn và phụ thuộc.',

                'progress' => 'Theo dõi tiến độ, ghi giờ và quản lý vướng mắc.',

                'milestones' => 'Quản lý mốc bàn giao, minh chứng và nghiệm thu.',

                'closure' => 'Kiểm tra điều kiện, đối chiếu và đóng dự án.',

                'wbs' => 'Gợi ý cấu trúc công việc từ bản mô tả dự án.',

                'risks' => 'Theo dõi nguy cơ trễ hạn và các yếu tố ảnh hưởng.',

                'audits' => 'Tra cứu lịch sử thao tác và thay đổi dữ liệu.',
            ];
        @endphp

        <div class="prj-card">

            <div class="prj-empty-state">

                <div class="prj-empty-icon">

                    <svg class="prj-icon"
                         viewBox="0 0 24 24"
                         aria-hidden="true">

                        <rect x="3" y="3"
                              width="18" height="18" rx="3"/>

                        <path d="M3 9h18M9 9v12"/>

                    </svg>

                </div>

                <h3>
                    {{ $projectTabs[$activeTab]['label'] }}
                </h3>

                <p>
                    {{ $previewDescriptions[$activeTab] ?? '' }}
                </p>

                <p>
                    Chức năng chưa được tích hợp vào bản xem thử.
                </p>

            </div>

        </div>

    @endif

    <p class="prj-table-footer">

        Bản xem thử giao diện Module Project.
        Dữ liệu minh họa, chưa kết nối nghiệp vụ thực tế.

    </p>

@endsection