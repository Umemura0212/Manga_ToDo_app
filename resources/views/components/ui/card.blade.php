@props([
    'task' => null,
    'archive' => false,
])
@php
    $base = 'rounded shadow p-4 mt-1 text-lg font-mono ';

    $css = [
        null => 'bg-white hover:bg-slate-200',
        0 => 'bg-white hover:bg-slate-200',
        1 => 'bg-blue-200 hover:bg-blue-300',
        2 => 'bg-emerald-200 hover:bg-emerald-300',
        3 => 'bg-red-200 hover:bg-red-300',
        'true' => 'bg-stone-200 hover:bg-stone-300 text-slate-500 line-through',
    ];

    if ($archive) {
        $task = 'true';
    }
@endphp
<div {{ $attributes->merge([
    'class' => $base . $css[$task],
]) }}>
    {{ $slot }}
</div>
