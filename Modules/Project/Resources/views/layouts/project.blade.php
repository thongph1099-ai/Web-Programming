@extends('project::layouts.app')

@section('title')
    {{ $projectHeader['name'] }}
@endsection

@section('page-title')
    {{ $projectHeader['name'] }}
@endsection

@section('description')
    {{ $projectHeader['code'] }}
    · Quản lý thông tin và hoạt động dự án
@endsection

@section('breadcrumbs')

    <span>/</span>

    <span>{{ $projectHeader['name'] }}</span>

@endsection

@section('actions')

    <a href="{{ $projectListUrl }}"
       class="prj-btn prj-btn-secondary">

        <svg class="prj-icon"
             viewBox="0 0 24 24"
             aria-hidden="true">

            <path d="M19 12H5"/>
            <path d="m12 19-7-7 7-7"/>

        </svg>

        Danh sách dự án

    </a>

@endsection

@section('content')

    {{-- ========== THÔNG TIN DỰ ÁN ========== --}}

    <div class="prj-summary">

        {{-- Người chủ trì --}}

        <div class="prj-summary-item">

            <div class="prj-summary-icon prj-indigo">

                <svg class="prj-icon"
                     viewBox="0 0 24 24"
                     aria-hidden="true">

                    <circle cx="12" cy="8" r="4"/>

                    <path d="M4 21v-2a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v2"/>

                </svg>

            </div>

            <div>

                <p class="prj-summary-label">
                    Người chủ trì
                </p>

                <p class="prj-summary-value">
                    {{ $projectHeader['manager'] ?? 'Chưa phân công' }}
                </p>

            </div>

        </div>

        {{-- Thời hạn --}}

        <div class="prj-summary-item">

            <div class="prj-summary-icon prj-blue">

                <svg class="prj-icon"
                     viewBox="0 0 24 24"
                     aria-hidden="true">

                    <rect x="3" y="5"
                          width="18" height="16" rx="2"/>

                    <path d="M16 3v4M8 3v4M3 10h18"/>

                </svg>

            </div>

            <div>

                <p class="prj-summary-label">
                    Thời hạn
                </p>

                <p class="prj-summary-value">
                    {{ $projectHeader['deadline'] ?? 'Chưa thiết lập' }}
                </p>

            </div>

        </div>

        {{-- Trạng thái --}}

        <div class="prj-summary-item">

            <div class="prj-summary-icon prj-green">

                <svg class="prj-icon"
                     viewBox="0 0 24 24"
                     aria-hidden="true">

                    <circle cx="12" cy="12" r="9"/>

                    <path d="m8 12 3 3 5-6"/>

                </svg>

            </div>

            <div>

                <p class="prj-summary-label">
                    Trạng thái
                </p>

                @php
                    $projectStatuses = [
                        'draft' => 'Nháp',
                        'active' => 'Đang thực hiện',
                        'paused' => 'Tạm dừng',
                        'completed' => 'Hoàn tất',
                        'cancelled' => 'Đã hủy',
                    ];

                    $status = $projectHeader['status'] ?? '';

                    $statusClass = isset($projectStatuses[$status])
                        ? $status
                        : 'draft';
                @endphp

                <span class="prj-badge prj-{{ $statusClass }}">

                    {{ $projectStatuses[$status] ?? 'Chưa xác định' }}

                </span>

            </div>

        </div>

    </div>

    {{-- ========== MENU CHỨC NĂNG ========== --}}

    {{-- ========== MENU CHỨC NĂNG ========== --}}

@php
    $aiKeys = ['wbs', 'risks'];

    $businessTabs = array_diff_key(
        $projectTabs,
        array_flip($aiKeys)
    );

    $aiTabs = array_intersect_key(
        $projectTabs,
        array_flip($aiKeys)
    );

    $isAiActive = in_array($activeTab, $aiKeys, true);
@endphp

<div class="prj-navigation-bar">

    {{-- Menu nghiệp vụ --}}

    <nav class="prj-project-nav"
         aria-label="Chức năng dự án">

        @foreach($businessTabs as $key => $tab)

            <a href="{{ $tab['url'] }}"
               class="prj-project-tab {{ $activeTab === $key ? 'active' : '' }}"
               @if($activeTab === $key) aria-current="page" @endif>

                {{ $tab['label'] }}

            </a>

        @endforeach

    </nav>

    {{-- ========== TRỢ LÝ AI ========== --}}

    @if(!empty($aiTabs))

        <div class="prj-ai-container">

            <details class="prj-ai-menu"
                     id="project-ai-menu">

                <summary class="prj-ai-trigger {{ $isAiActive ? 'is-active' : '' }}">

                    {{-- Icon AI --}}

                    <svg class="prj-ai-sparkle"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M12 3l2.4 6.6L21 12l-6.6 2.4L12 21l-2.4-6.6L3 12l6.6-2.4L12 3Z"/>

                        <path d="M19 2v5M16.5 4.5h5"/>

                        <path d="M5 17v4M3 19h4"/>

                    </svg>

                    <span>Trợ lý AI</span>

                    {{-- Mũi tên --}}

                    <svg class="prj-ai-chevron"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="m6 9 6 6 6-6"/>

                    </svg>

                </summary>

                {{-- Menu mở rộng AI --}}

                <div class="prj-ai-dropdown">

                    <div class="prj-ai-header">

                        <div class="prj-ai-logo">

                            <svg class="prj-icon"
                                 viewBox="0 0 24 24"
                                 aria-hidden="true">

                                <path d="M12 3l2.4 6.6L21 12l-6.6 2.4L12 21l-2.4-6.6L3 12l6.6-2.4L12 3Z"/>

                                <path d="M19 2v5M16.5 4.5h5"/>

                            </svg>

                        </div>

                        <div>

                            <p class="prj-ai-title">
                                Trợ lý dự án
                            </p>

                            <p class="prj-ai-subtitle">
                                Công cụ hỗ trợ bằng AI
                            </p>

                        </div>

                    </div>

                    <div class="prj-ai-options">

                        {{-- MF-06: AI gợi ý WBS --}}

                        @isset($aiTabs['wbs'])

                            <a href="{{ $aiTabs['wbs']['url'] }}"
                               class="prj-ai-option {{ $activeTab === 'wbs' ? 'is-active' : '' }}"
                               @if($activeTab === 'wbs') aria-current="page" @endif>

                                <div class="prj-ai-option-icon prj-ai-wbs">

                                    <svg class="prj-icon"
                                         viewBox="0 0 24 24"
                                         aria-hidden="true">

                                        <rect x="9" y="3"
                                              width="6" height="5"
                                              rx="1.5"/>

                                        <rect x="3" y="16"
                                              width="6" height="5"
                                              rx="1.5"/>

                                        <rect x="15" y="16"
                                              width="6" height="5"
                                              rx="1.5"/>

                                        <path d="M12 8v4M6 16v-4h12v4"/>

                                    </svg>

                                </div>

                                <div class="prj-ai-option-content">

                                    <span class="prj-ai-option-title">
                                        Gợi ý WBS
                                    </span>

                                    <span class="prj-ai-option-description">
                                        Phân rã công việc từ mô tả dự án.
                                    </span>

                                </div>

                                <svg class="prj-icon prj-ai-arrow"
                                     viewBox="0 0 24 24"
                                     aria-hidden="true">

                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>

                                </svg>

                            </a>

                        @endisset

                        {{-- MF-07: AI dự báo rủi ro --}}

                        @isset($aiTabs['risks'])

                            <a href="{{ $aiTabs['risks']['url'] }}"
                               class="prj-ai-option {{ $activeTab === 'risks' ? 'is-active' : '' }}"
                               @if($activeTab === 'risks') aria-current="page" @endif>

                                <div class="prj-ai-option-icon prj-ai-risks">

                                    <svg class="prj-icon"
                                         viewBox="0 0 24 24"
                                         aria-hidden="true">

                                        <path d="M3 3v18h18"/>

                                        <path d="m7 14 4-4 4 3 6-7"/>

                                        <path d="M16 6h5v5"/>

                                    </svg>

                                </div>

                                <div class="prj-ai-option-content">

                                    <span class="prj-ai-option-title">
                                        Dự báo rủi ro
                                    </span>

                                    <span class="prj-ai-option-description">
                                        Phân tích nguy cơ trễ hạn công việc.
                                    </span>

                                </div>

                                <svg class="prj-icon prj-ai-arrow"
                                     viewBox="0 0 24 24"
                                     aria-hidden="true">

                                    <path d="M5 12h14"/>
                                    <path d="m12 5 7 7-7 7"/>

                                </svg>

                            </a>

                        @endisset

                    </div>

                    <div class="prj-ai-footer">

                        Kết quả AI mang tính hỗ trợ quyết định.

                    </div>

                </div>

            </details>

        </div>

    @endif

</div>

    {{-- ========== TIÊU ĐỀ CHỨC NĂNG ========== --}}

    @hasSection('project-title')

        <div class="prj-section-heading">

            <div>

                <h2>
                    @yield('project-title')
                </h2>

                @hasSection('project-description')

                    <p class="prj-card-description">
                        @yield('project-description')
                    </p>

                @endif

            </div>

            @hasSection('project-actions')

                <div class="prj-actions">

                    @yield('project-actions')

                </div>

            @endif

        </div>

    @endif

    {{-- ========== NỘI DUNG TỪNG CHỨC NĂNG ========== --}}

    @yield('project-content')

@endsection

@push('scripts')

    <script>
        (() => {
            const aiMenu = document.getElementById('project-ai-menu');

            if (!aiMenu) {
                return;
            }

            const trigger = aiMenu.querySelector('summary');

            // Đóng menu khi nhấn ra bên ngoài.
            document.addEventListener('click', (event) => {
                if (!aiMenu.contains(event.target)) {
                    aiMenu.open = false;
                }
            });

            // Đóng menu khi nhấn Escape.
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && aiMenu.open) {
                    aiMenu.open = false;
                    trigger.focus();
                }
            });

            // Đóng khi người dùng di chuyển focus ra ngoài.
            document.addEventListener('focusin', (event) => {
                if (!aiMenu.contains(event.target)) {
                    aiMenu.open = false;
                }
            });
        })();
    </script>

@endpush