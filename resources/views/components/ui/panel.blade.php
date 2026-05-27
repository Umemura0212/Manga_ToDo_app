@props([
    'plots' => null,
])

@php
    $base = 'space-y-6 rounded-[2rem] border border-slate-200/70  p-6 shadow-lg shadow-slate-200/50';

    $plots_css = [
        null => 'bg-white/90',
        0 => 'bg-red-100/50',
        1 => 'bg-yellow-100/50',
        2 => 'bg-lime-100/50',
        3 => 'bg-cyan-100/50',
        4 => 'bg-slate-100/50',
    ];
@endphp

<div {{ $attributes->merge([
    'class' => $base . ' ' . $plots_css[$plots],
]) }}>
    {{ $slot }}
</div>
