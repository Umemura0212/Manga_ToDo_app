@foreach ($projects as $pro)
    @if ($pro->id == $task->project_id)
        <a href="{{ route('tasks.show', ['project' => $pro, 'task' => $task]) }}">
            @php
                $base = 'rounded text-sm px-2 py-1 mt-1 ';

                $task_css = [
                    0 => 'bg-stone-100 hover:bg-stone-300 text-stone-600 border border-stone-600',
                    1 => 'bg-blue-500/70 hover:bg-blue-700/70 text-white',
                    2 => 'bg-emerald-500/70 hover:bg-emerald-700/70 text-white',
                    3 => 'bg-red-500/70 hover:bg-red-700/70 text-white',
                ];

                $css = $base . $task_css[$task->status];
            @endphp
            <div class="{{ $css }}">
                {{ $task->title }}
            </div>
        </a>
    @endif
@endforeach
