<div
    {{ $attributes->merge([
        'class' => 'grid gap-6 min-[1500px]:grid-cols-[minmax(0,2fr)_600px] min-[1280px]:grid-cols-[minmax(0,2fr)_300px]',
    ]) }}>
    {{ $slot }}
</div>
