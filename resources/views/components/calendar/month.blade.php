@props(['weeks', 'ym', 'tasks', 'projects'])

<x-calendar.header />
<div class="space-y-0.5 mb-3">
    @foreach ($weeks as $week)
        <div class="grid grid-cols-7 gap-1">
            @foreach ($week as $day)
                @php
                    $dateKey = $day ? sprintf('%s-%02d', $ym, $day) : null;
                @endphp

                <x-calendar.day_cell :day="$day" :date-key="$dateKey" :tasks="$tasks" :projects="$projects"
                    :ym="$ym" />
            @endforeach
        </div>
    @endforeach
</div>
