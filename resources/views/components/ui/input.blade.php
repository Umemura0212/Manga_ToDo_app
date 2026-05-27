@props(['name', 'holder' => null, 'type', 'value' => null, 'add' => null, 'len' => null])

<input type="{{ $type }}" value="{{ $value }}" placeholder="{{ $holder }}" name="{{ $name }}"
    maxlength="{{ $len }}" {{ $add }} @if ($type == 'number') min="0" max="100" @endif
    {{ $attributes->merge([
        'class' => 'max-w-4/5 rounded border border-gray-400 px-3 py-2 m-1',
    ]) }}>
