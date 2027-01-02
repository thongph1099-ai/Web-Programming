@extends('project::layouts.project')

@section('project-title', 'Tiến độ')
@section('project-description', 'Trạng thái của các công việc đã chốt kế hoạch.')

@section('project-content')
    @if($draftCount > 0)
        <div class="prj-alert prj-info">Còn {{ $draftCount }} công việc chưa chốt kế hoạch nên chưa theo dõi tiến độ được.</div>
    @endif

    <div class="prj-card">
        <p>
            <strong>Hoàn tất {{ $counts['done'] ?? 0 }}/{{ $tasks->count() }} công việc.</strong>
            @foreach($labels as $status => $label)
                <span class="prj-badge {{ $colors[$status] }}">{{ $label }}: {{ $counts[$status] ?? 0 }}</span>
            @endforeach
        </p>

        <div class="prj-table-wrap">
            <table class="prj-table">
                <thead>
                    <tr>
                        <th scope="col">Công việc</th>
                        <th scope="col">Người nhận</th>
                        <th scope="col">Trạng thái</th>
                        <th scope="col">Hạn</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td style="padding-left: {{ 16 + 24 * substr_count($task->code, '.') }}px;">
                                <span class="prj-code">{{ $task->code }}</span>
                                <a href="{{ route('modules.project.progress.show', [$projectHeader['id'], $task->id]) }}"><strong>{{ $task->title }}</strong></a>
                            </td>
                            <td>{{ $task->assignee?->name ?? 'Chưa giao' }}</td>
                            <td><span class="prj-badge {{ $colors[$task->status] }}">{{ $labels[$task->status] }}</span></td>
                            <td>
                                {{ $task->due_on?->format('d/m/Y') ?? '—' }}
                                @if($task->status !== 'done' && $task->due_on?->lt(today())) <br><small class="prj-field-error">Quá hạn</small> @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="prj-empty">Chưa có công việc nào được chốt kế hoạch.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
