@if ($day)
    <div class="border min-h-16 p-2 bg-white shadow-md">
        <div class="text-sm font-semibold mb-2">
            {{ $day }}
        </div>

        <div class="space-y-1">
            @foreach ($tasks as $task)
                @if ($task->task_limit == $dateKey)
                    <x-calendar.task_card :task="$task" :projects="$projects" />
                @endif
            @endforeach
        </div>
    </div>
@else
    <div class="border min-h-16 bg-gray-100"></div>
    {{-- bg-white p-7 border shadow-md --}}
@endif
