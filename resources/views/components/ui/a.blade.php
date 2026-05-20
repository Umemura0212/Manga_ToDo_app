<div
    {{ $attributes->merge([
        'class' => 'border-2 bg-slate-100 text-slate-500 hover:bg-slate-400 hover:text-white max-w-35 py-2 text-center',
    ]) }}>
    {{ $slot }}
</div>
