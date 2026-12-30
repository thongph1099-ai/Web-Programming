@extends('project::layouts.app')

@section('title', 'Mốc bàn giao')

@section('page-title', 'Nghiệm thu mốc bàn giao')

@section('description', 'Nộp minh chứng, duyệt và trả lại các mốc bàn giao.')

@section('breadcrumbs')
    <span>/</span>
    <span>Mốc bàn giao</span>
@endsection

@section('content')

    @include('project::milestones.panel')

    <p class="prj-table-footer">
        Giao diện MF-04, đang dùng dữ liệu giả. Các nút chưa hoạt động.
    </p>

@endsection
