<div
    class="
        group
        relative
        overflow-hidden
        rounded-3xl
        border
        border-slate-200
        bg-white/80
        backdrop-blur-xl
        p-6
        shadow-sm
        transition-all
        duration-300
        hover:-translate-y-2
        hover:shadow-xl
    ">

    <div
        class="
            absolute
            inset-0
            bg-gradient-to-br
            {{ $gradient }}
            opacity-70
        ">
    </div>

    <div class="relative">

        <div
            class="
                flex
                items-start
                justify-between
            ">

            <div>

                <p
                    class="
                        text-sm
                        font-semibold
                        uppercase
                        tracking-wide
                        text-slate-500
                    ">

                    {{ $title }}

                </p>

                <h2
                    class="
                        mt-3
                        text-3xl
                        font-black
                        text-slate-800
                    ">

                    {{ $value }}

                </h2>

            </div>

            <div
                class="
                    flex
                    h-14
                    w-14
                    items-center
                    justify-center
                    rounded-2xl
                    {{ $iconBackground }}
                    text-2xl
                ">

                {!! $icon !!}

            </div>

        </div>

        <div
            class="
                mt-6
                h-2
                overflow-hidden
                rounded-full
                bg-slate-200
            ">

            <div
                class="
                    h-full
                    w-2/3
                    rounded-full
                    bg-gradient-to-r
                    from-indigo-500
                    to-cyan-500
                    transition-all
                    duration-700
                    group-hover:w-full
                ">
            </div>

        </div>

    </div>

</div>