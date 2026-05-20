@props(['name', 'label' => null])

<div class="space-y-1">
    @if ($label)
        <label>{{ $label }}</label>
    @endif

    <input name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'w-full rounded border px-3 py-2',
        ]) }}>
</div>
