<div {{ $attributes->merge([
    'class' => 'bg-white rounded shadow p-4 mt-1 text-lg',
]) }}>
    {{ $slot }}
</div>
