<div>
    <button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => 'inline-flex items-center justify-center rounded-lg px-5 py-2.5 font-medium transition duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 ' . $classes()
    ]) }}
>
    {{ $slot }}
</button>
</div>