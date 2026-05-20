@props(['href'])

<a href="{{ $href }}" {{ $attributes->merge([
    'class' => 'w-full rounded border px-3 py-2',
]) }}>
    {{ $slot }}
</a>
