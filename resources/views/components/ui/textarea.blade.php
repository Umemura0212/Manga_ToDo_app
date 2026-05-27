@props(['name', 'holder'])
<textarea name="{{ $name }}" placeholder="{{ $holder }}"
    {{ $attributes->merge([
        'class' =>
            'bg-gray-100 bg-opacity-50 rounded border border-gray-300 focus:bg-white focus:border-gray-500 text-base outline-none text-gray-700 py-1 px-3 resize-y leading-6 transition-colors duration-200 ease-in-out',
    ]) }}>{{ $slot }}</textarea>
