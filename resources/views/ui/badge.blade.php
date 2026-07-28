<span
    {{ $attributes->merge([

        'class' => '
            rounded-full
            bg-indigo-100
            px-3
            py-1
            text-xs
            font-semibold
            text-indigo-700
        '

    ]) }}>

    {{ $slot }}

</span>