@foreach ($projects as $pro)
    @if ($pro->id == $task->project_id)
        <a href="{{ route('tasks.show', ['project' => $pro, 'task' => $task]) }}">
            @php
                $base = 'rounded text-white text-sm px-2 py-1 mt-1';

                $task_css = [
                    1 => 'bg-blue-500/70 hover:bg-blue-700/70',
                    2 => 'bg-emerald-500/70 hover:bg-emerald-700/70',
                    3 => 'bg-red-500/70 hover:bg-red-700/70',
                ];

                $css = $base . ' ' . $task_css[$task->status];
            @endphp
            <div class="{{ $css }}">
                {{ $task->title }}
            </div>
        </a>
    @endif
@endforeach
