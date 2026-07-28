@props([
    'title',
    'subtitle'
])

<div class="mb-10">

    <h1
        class="
            text-4xl
            font-black
            tracking-tight
            text-white
        "
    >
        {{ $title }}
    </h1>

    <p
        class="
            mt-3
            text-base
            leading-7
            text-slate-400
        "
    >
        {{ $subtitle }}
    </p>

</div>