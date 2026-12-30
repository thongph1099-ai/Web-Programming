<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dự án') | ERP Core</title>

    {{-- CSS dùng chung của Module Project --}}
    @include('project::layouts.styles')

    {{-- CSS riêng của từng chức năng --}}
    @stack('styles')
</head>

<body>

    {{-- ================= HEADER ================= --}}

    <header class="prj-header">
        <div class="prj-container">

            <div class="prj-topbar">

                <a href="{{ route('home') }}" class="prj-brand">
                    ERP<span>.CORE</span>
                </a>

                @auth
                    <div class="prj-user">

                        <a href="{{ route('home') }}">
                            Ứng dụng
                        </a>

                        @if(auth()->user()->is_super_admin && Route::has('admin.system-config'))
                            <a href="{{ route('admin.system-config') }}">
                                Cấu hình hệ thống
                            </a>
                        @endif

                        <div class="prj-profile">
                            <span class="prj-avatar">
                                {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                            </span>

                            <span>
                                {{ auth()->user()->name }}
                            </span>
                        </div>

                        <form method="POST"
                              action="{{ route('logout') }}">

                            @csrf

                            <button type="submit" class="prj-logout">
                                Đăng xuất
                            </button>

                        </form>

                    </div>
                @endauth

            </div>

            {{-- ================= MENU MODULE ================= --}}

            @auth
                @can('access Project')

                    <nav class="prj-nav"
                         aria-label="Điều hướng dự án">

                        @php
                            $projectListRoute = null;

                            if (Route::has('modules.project.projects.index')) {
                                $projectListRoute = 'modules.project.projects.index';
                            } elseif (
                                app()->environment('local')
                                && Route::has('modules.project.preview')
                            ) {
                                $projectListRoute = 'modules.project.preview';
                            }

                            $projectTabActive = request()->routeIs(
                                'modules.project.projects.*',
                                'modules.project.preview',
                                'modules.project.preview.*'
                                );
                        @endphp

                        @if($projectListRoute)
                            <a href="{{ route($projectListRoute) }}"
                               class="{{ $projectTabActive ? 'active' : '' }}"
                               @if($projectTabActive) aria-current="page" @endif>

                                <svg class="prj-icon"
                                     viewBox="0 0 24 24"
                                     aria-hidden="true">

                                    <path d="M3 7V5a2 2 0 0 1 2-2h5l2 3h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>

                                    <path d="M3 10h18"/>

                                </svg>

                                Dự án

                            </a>
                        @endif

                        @if(Route::has('modules.project.milestones'))
                            <a href="{{ route('modules.project.milestones') }}"
                               class="{{ request()->routeIs('modules.project.milestones*') ? 'active' : '' }}"
                               @if(request()->routeIs('modules.project.milestones*')) aria-current="page" @endif>

                                <svg class="prj-icon"
                                     viewBox="0 0 24 24"
                                     aria-hidden="true">

                                    <path d="M5 21V4"/>

                                    <path d="M5 4c5-4 9 4 15 0v10c-6 4-10-4-15 0"/>

                                </svg>

                                Mốc bàn giao

                            </a>
                        @endif

                        @if(Route::has('modules.project.examples.index'))
                            <a href="{{ route('modules.project.examples.index') }}"
                               class="{{ request()->routeIs('modules.project.examples.*') ? 'active' : '' }}"
                               @if(request()->routeIs('modules.project.examples.*')) aria-current="page" @endif>

                                <svg class="prj-icon"
                                     viewBox="0 0 24 24"
                                     aria-hidden="true">

                                    <path d="M4 5a3 3 0 0 1 3-2h5v18H7a3 3 0 0 0-3 1Z"/>

                                    <path d="M20 5a3 3 0 0 0-3-2h-5v18h5a3 3 0 0 1 3 1Z"/>

                                </svg>

                                Thực hành

                            </a>
                        @endif

                        {{-- Menu bổ sung của từng luồng --}}
                        @yield('navigation')

                    </nav>

                @endcan
            @endauth

        </div>
    </header>

    {{-- ================= NỘI DUNG ================= --}}

    <main class="prj-container prj-main">

        {{-- Breadcrumbs --}}

        <nav class="prj-breadcrumb"
             aria-label="Đường dẫn trang">

            <a href="{{ route('home') }}">
                Ứng dụng
            </a>

            <span>/</span>

            <span>Dự án</span>

            @yield('breadcrumbs')

        </nav>

        {{-- Tiêu đề trang --}}

        <div class="prj-heading">

            <div>

                <h1>
                    @yield('page-title', 'Quản lý dự án')
                </h1>

                @hasSection('description')
                    <p class="prj-description">
                        @yield('description')
                    </p>
                @endif

            </div>

            @hasSection('actions')
                <div class="prj-actions">
                    @yield('actions')
                </div>
            @endif

        </div>

        {{-- Thông báo thành công --}}

        @if(session('status'))
            <div class="prj-alert prj-success" role="status">
                {{ session('status') }}
            </div>
        @endif

        {{-- Thông báo lỗi --}}

        @if(session('error'))
            <div class="prj-alert prj-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Cảnh báo nghiệp vụ --}}

        @if(session('warning'))
            <div class="prj-alert prj-warning" role="alert">
                {{ session('warning') }}
            </div>
        @endif

        {{-- Xung đột cập nhật dữ liệu --}}

        @if(session('conflict'))
            <div class="prj-alert prj-warning" role="alert">
                {{ session('conflict') }}
            </div>
        @endif

        {{-- Không đủ quyền --}}

        @if(session('forbidden'))
            <div class="prj-alert prj-error" role="alert">
                {{ session('forbidden') }}
            </div>
        @endif

        {{-- Lỗi validation --}}

        @if(isset($errors) && $errors->any())

            <div class="prj-alert prj-error" role="alert">

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        {{-- Nội dung của từng chức năng --}}

        @yield('content')

    </main>

    {{-- JavaScript riêng của từng chức năng --}}

    @stack('scripts')

</body>

</html>