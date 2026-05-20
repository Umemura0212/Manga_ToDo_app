<div {{ $attributes->merge([
    'class' => 'grid gap-6 xl:grid-cols-[minmax(0,2fr)_600px]',
]) }}>
    {{ $slot }}
</div>
