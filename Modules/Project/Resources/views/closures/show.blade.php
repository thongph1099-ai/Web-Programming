@extends('project::layouts.project')

@section('project-title')
    Đóng dự án
@endsection

@section('project-description')
    Dữ liệu giả, chưa tích hợp thật. Nút đóng chưa lưu gì.
@endsection

@section('project-content')

    <div class="prj-card">
        <h3 class="prj-card-title">Điều kiện đóng</h3>
        <div class="prj-table-wrap">
            <table class="prj-table">
                <thead><tr><th>Điều kiện</th><th>Chi tiết</th><th>Kết quả</th></tr></thead>
                <tbody>
                    @foreach($conditions as $condition)
                        <tr>
                            <td>{{ $condition['label'] }}</td>
                            <td>{{ $condition['detail'] }}</td>
                            <td><span class="prj-badge {{ $condition['passed'] ? 'prj-completed' : 'prj-cancelled' }}">{{ $condition['passed'] ? 'Đạt' : 'Chưa đạt' }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="prj-card">
        <h3 class="prj-card-title">Việc còn mở</h3>
        <div class="prj-table-wrap">
            <table class="prj-table">
                <thead><tr><th>Mã</th><th>Công việc</th><th>Người nhận</th><th>Hạn</th><th>Loại</th></tr></thead>
                <tbody>
                    @forelse($openTasks as $task)
                        <tr>
                            <td>{{ $task['code'] }}</td>
                            <td>{{ $task['title'] }} @if($task['blocker'])<div>Vướng: {{ $task['blocker'] }}</div>@endif</td>
                            <td>{{ $task['assignee'] }}</td>
                            <td>{{ $task['due_on'] }}</td>
                            <td>{{ $task['is_required'] ? 'Bắt buộc' : 'Không bắt buộc' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Không còn việc nào đang mở.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="prj-card">
        <label class="prj-label" for="summary">Nhận xét kết quả</label>
        <textarea class="prj-input" id="summary" rows="3"></textarea>
        <p>{{ $canClose ? 'Đủ điều kiện đóng. Việc còn mở không bắt buộc sẽ ghi vào phần tồn.' : 'Chưa đóng được vì còn điều kiện chưa đạt.' }}</p>
        <button type="button" id="close-project" class="prj-btn" @disabled(! $canClose)>Đóng dự án</button>
    </div>

@endsection