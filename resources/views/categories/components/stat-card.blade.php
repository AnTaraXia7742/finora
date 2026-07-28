<div
    class="
        rounded-3xl
        border
        border-slate-200
        bg-white/80
        p-6
        shadow-sm
        backdrop-blur-xl
    ">

    <p
        class="
            text-sm
            font-medium
            text-slate-500
        ">

        {{ $title }}

    </p>

    <h2
        class="
            mt-4
            text-4xl
            font-black
            text-slate-800
        ">

        {{ $value }}

    </h2>

    <div
        class="
            mt-6
            h-2
            rounded-full
            bg-slate-200
        ">

        <div
            class="
                h-full
                w-2/3
                rounded-full
                bg-{{ $color }}-500
            ">

        </div>

    </div>

</div>