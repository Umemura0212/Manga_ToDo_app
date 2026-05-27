@props(['var' => 'link'])

@php
    $base = 'py-2 text-center rounded cursor-pointer text-lg';

    $styles = [
        'button' => 'border-2 bg-slate-100 text-slate-500 hover:bg-slate-400 hover:text-white px-4 font-medium',
        'link' => 'border-1 bg-slate-500 text-slate-100 hover:bg-slate-600 hover:text-white w-35 font-semibold',
    ];
@endphp

<div {{ $attributes->merge([
    'class' => $base . ' ' . $styles[$var],
]) }}>
    {{ $slot }}
</div>
