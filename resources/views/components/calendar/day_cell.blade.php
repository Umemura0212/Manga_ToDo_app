@if ($day)
    <div class="border min-h-16 p-2 bg-white shadow-md">
        <div class="text-sm font-semibold mb-2">
            @php
                $now = now()->format('d');
                $month = now()->format('Y-m');
            @endphp
            @if ($day == $now && $ym == $month)
                <div class="border w-fit px-1 rounded-full border-pink-500 text-pink-600">
                    {{ $day }}
                </div>
            @else
                {{ $day }}
            @endif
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
    <div class="border min-h-16 bg-gray-200"></div>
    {{-- bg-white p-7 border shadow-md --}}
@endif
