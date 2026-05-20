@props([
    'type' => 'button',
    'variant' => 'primary',
])

@php
    $base = 'px-4 py-2 rounded text-sm font-medium';

    $styles = [
        'primary' => 'border-2 bg-slate-100 text-slate-500 hover:bg-slate-400 hover:text-white',
        'danger' => 'border-2 bg-red-100 text-red-500 hover:bg-red-400 hover:text-white',
        'secondary' => 'bg-gray-200 hover:bg-gray-300',
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge([
    'class' => $base . ' ' . $styles[$variant],
]) }}>
    {{ $slot }}
</button>
