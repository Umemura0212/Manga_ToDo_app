@props([
    'task' => null,
    'plot' => null,
])
@php
    $base = 'rounded shadow p-4 mt-1 text-lg';

    $task_css = [
        null => '',
        0 => 'bg-white hover:bg-slate-200',
        1 => 'bg-blue-200 hover:bg-blue-300',
        2 => 'bg-emerald-200 hover:bg-emerald-300',
        3 => 'bg-red-200 hover:bg-red-300',
    ];
    $plot_css = [
        null => '',
        0 => 'bg-slate-100 hover:bg-slate-400',
        1 => 'bg-slate-100 hover:bg-slate-400',
        2 => 'bg-slate-100 hover:bg-slate-400',
        3 => 'bg-slate-100 hover:bg-slate-400',
        4 => 'bg-slate-100 hover:bg-slate-400',
    ];
@endphp
<div {{ $attributes->merge([
    'class' => $base . ' ' . $task_css[$task] . ' ' . $plot_css[$plot],
]) }}>
    {{ $slot }}
</div>
