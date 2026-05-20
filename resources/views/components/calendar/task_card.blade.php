@foreach ($projects as $pro)
    @if ($pro->id == $task->project_id)
        <a href="{{ route('tasks.show', ['project' => $pro, 'task' => $task]) }}">
            <div class="rounded bg-indigo-300 text-white text-sm px-2 py-1 mt-1">
                {{ $task->title }}
            </div>
        </a>
    @endif
@endforeach
