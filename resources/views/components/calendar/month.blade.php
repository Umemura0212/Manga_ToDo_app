@props(['weeks', 'ym', 'tasks', 'projects'])
<div class="bg-white p-7 rounded-xl shadow-lg m-5 w-2/4 h-2/4">
    <x-calendar.header />
    <div class="space-y-1">
        @foreach ($weeks as $week)
            <div class="grid grid-cols-7 gap-1">
                @foreach ($week as $day)
                    @php
                        $dateKey = $day ? sprintf('%s-%02d', $ym, $day) : null;
                    @endphp

                    <x-calendar.day-cell :day="$day" :date-key="$dateKey" :tasks="$tasks" :projects="$projects" />
                @endforeach
            </div>
        @endforeach
    </div>
</div>
