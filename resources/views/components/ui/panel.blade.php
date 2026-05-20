<div
    {{ $attributes->merge([
        'class' => 'space-y-6 rounded-[2rem] border border-slate-200/70 bg-white/90 p-6 shadow-lg shadow-slate-200/50',
    ]) }}>
    {{ $slot }}
</div>
