@props([
    'type' => 'button',
    'variant' => 'primary',
])

@php
    $base = 'px-4 py-2 rounded text-sm font-medium';

    $styles = [
        'primary' => 'bg-blue-500 text-white hover:bg-blue-600',
        'danger' => 'bg-red-500 text-white hover:bg-red-600',
        'secondary' => 'bg-gray-200 hover:bg-gray-300',
    ];
@endphp

<button type="{{ $type }}" {{ $attributes->merge([
    'class' => $base . ' ' . $styles[$variant],
]) }}>
    {{ $slot }}
</button>
