@extends('project::layouts.app')

@section('title', 'Danh sách dự án')

@section('page-title', 'Danh sách dự án')

@section('description', 'Quản lý và theo dõi các dự án của bạn.')

@section('breadcrumbs')
    <span>/</span>
    <span>Danh sách dự án</span>
@endsection

@section('actions')

    <button type="button"
            class="prj-btn"
            disabled
            title="Chức năng đang được phát triển">

        <svg class="prj-icon"
             viewBox="0 0 24 24"
             aria-hidden="true">

            <path d="M12 5v14M5 12h14"/>

        </svg>

        Tạo dự án

    </button>

@endsection

@section('content')

    {{-- ================= THỐNG KÊ ================= --}}

    <div class="prj-stats">

        {{-- Tổng dự án --}}

        <div class="prj-stat">

            <div class="prj-stat-icon prj-indigo">

                <svg class="prj-icon"
                     viewBox="0 0 24 24"
                     aria-hidden="true">

                    <rect x="3" y="3" width="7" height="7" rx="2"/>
                    <rect x="14" y="3" width="7" height="7" rx="2"/>
                    <rect x="3" y="14" width="7" height="7" rx="2"/>
                    <rect x="14" y="14" width="7" height="7" rx="2"/>

                </svg>

            </div>

            <div>
                <p class="prj-stat-label">Tổng dự án</p>

                <p class="prj-stat-value">
                    {{ $projects->count() }}
                </p>
            </div>

        </div>

        {{-- Đang thực hiện --}}

        <div class="prj-stat">

            <div class="prj-stat-icon prj-blue">

                <svg class="prj-icon"
                     viewBox="0 0 24 24"
                     aria-hidden="true">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>

                </svg>

            </div>

            <div>
                <p class="prj-stat-label">Đang thực hiện</p>

                <p class="prj-stat-value">
                    {{ $projects->where('status', 'active')->count() }}
                </p>
            </div>

        </div>

        {{-- Hoàn tất --}}

        <div class="prj-stat">

            <div class="prj-stat-icon prj-green">

                <svg class="prj-icon"
                     viewBox="0 0 24 24"
                     aria-hidden="true">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="m8 12 3 3 5-6"/>

                </svg>

            </div>

            <div>
                <p class="prj-stat-label">Hoàn tất</p>

                <p class="prj-stat-value">
                    {{ $projects->where('status', 'completed')->count() }}
                </p>
            </div>

        </div>

        {{-- Bản nháp --}}

        <div class="prj-stat">

            <div class="prj-stat-icon prj-amber">

                <svg class="prj-icon"
                     viewBox="0 0 24 24"
                     aria-hidden="true">

                    <path d="M14 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-9"/>

                    <path d="m15 5 4 4M10 14l-1 4 4-1 8-8-4-4Z"/>

                </svg>

            </div>

            <div>
                <p class="prj-stat-label">Bản nháp</p>

                <p class="prj-stat-value">
                    {{ $projects->where('status', 'draft')->count() }}
                </p>
            </div>

        </div>

    </div>

    {{-- ================= DANH SÁCH ================= --}}

    <div class="prj-card">

        <div class="prj-toolbar">

            {{-- Tìm kiếm --}}

            <div class="prj-search">

                <svg class="prj-icon"
                     viewBox="0 0 24 24"
                     aria-hidden="true">

                    <circle cx="11" cy="11" r="7"/>
                    <path d="m16 16 5 5"/>

                </svg>

                <input type="search"
                       id="project-search"
                       class="prj-input"
                       placeholder="Tìm tên, mã dự án hoặc chủ trì..."
                       aria-label="Tìm kiếm dự án">

            </div>

            {{-- Bộ lọc --}}

            <select id="project-filter"
                    class="prj-input prj-filter"
                    aria-label="Lọc trạng thái">

                <option value="">Tất cả trạng thái</option>
                <option value="active">Đang thực hiện</option>
                <option value="draft">Nháp</option>
                <option value="paused">Tạm dừng</option>
                <option value="completed">Hoàn tất</option>
                <option value="cancelled">Đã hủy</option>

            </select>

        </div>

        {{-- Bảng dữ liệu --}}

        <div class="prj-table-wrap">

            <table class="prj-table">

                <thead>
                    <tr>
                        <th scope="col">Mã dự án</th>
                        <th scope="col">Tên dự án</th>
                        <th scope="col">Chủ trì</th>
                        <th scope="col">Thời hạn</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Thao tác</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($projects as $project)

                        <tr data-project-row
                            data-status="{{ $project['status'] }}"
                            data-search="{{ $project['code'].' '.$project['name'].' '.$project['manager'] }}">

                            <td>
                                <span class="prj-code">
                                    {{ $project['code'] }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ $project['name'] }}
                                </strong>
                            </td>

                            <td>
                                <div class="prj-person">

                                    <span class="prj-avatar {{ $project['color'] }}">
                                        {{ $project['avatar'] }}
                                    </span>

                                    {{ $project['manager'] }}

                                </div>
                            </td>

                            <td>
                                {{ $project['deadline'] }}
                            </td>

                            <td>

                                <span class="prj-badge prj-{{ $project['status'] }}">
                                    {{ $project['label'] }}
                                </span>

                            </td>
                            <td>

    <a href="{{ route('modules.project.preview.show', [
            'code' => $project['code']
        ]) }}"
       class="prj-btn prj-btn-secondary prj-btn-sm">

        Chi tiết

        <svg class="prj-icon"
             viewBox="0 0 24 24"
             aria-hidden="true">

            <path d="M5 12h14"/>

            <path d="m12 5 7 7-7 7"/>

        </svg>

    </a>

</td>

                        </tr>

                    @endforeach

                    <tr id="project-empty" hidden>
                        <td colspan="6">
                            <div class="prj-empty">
                                Không tìm thấy dự án phù hợp.
                            </div>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="prj-table-footer" aria-live="polite">

            Hiển thị

            <strong id="project-count">
                {{ $projects->count() }}
            </strong>

            trên {{ $projects->count() }} dự án

        </div>

    </div>

    <p class="prj-table-footer">
        Bản xem thử giao diện MF-01. Dữ liệu minh họa,
        chưa kết nối nghiệp vụ tạo dự án.
    </p>

@endsection

@push('scripts')

    <script>
        (() => {
            const search = document.getElementById('project-search');

            const filter = document.getElementById('project-filter');

            const rows = document.querySelectorAll('[data-project-row]');

            const count = document.getElementById('project-count');

            const empty = document.getElementById('project-empty');

            function normalizeText(value) {
                return value
                    .toLocaleLowerCase('vi')
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .replace(/đ/g, 'd')
                    .trim();
            }

            function filterProjects() {
                const keyword = normalizeText(search.value);
                const status = filter.value;

                let visible = 0;

                rows.forEach(row => {
                    const content = normalizeText(row.dataset.search);

                    const matchKeyword = content.includes(keyword);

                    const matchStatus =
                        !status || row.dataset.status === status;

                    row.hidden = !(matchKeyword && matchStatus);

                    if (!row.hidden) {
                        visible++;
                    }
                });

                count.textContent = visible;
                empty.hidden = visible !== 0;
            }

            search.addEventListener('input', filterProjects);

            filter.addEventListener('change', filterProjects);
        })();
    </script>

@endpush