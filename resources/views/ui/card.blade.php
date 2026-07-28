<x-ui.card>
<div
    {{ $attributes->merge([

        'class' => '
            rounded-3xl
            border
            border-slate-200
            bg-white
            shadow-sm
            transition-all
            duration-300
            hover:-translate-y-1
            hover:shadow-xl
        '

    ]) }}>

    {{ $slot }}

</div>
</x-ui.card>