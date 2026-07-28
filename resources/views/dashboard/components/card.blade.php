<div
    class="
        group
        relative
        overflow-hidden
        rounded-3xl
        border
        border-slate-200
        bg-white/80
        p-6
        backdrop-blur-xl
        shadow-sm
        transition-all
        duration-300
        hover:-translate-y-2
        hover:border-indigo-300
        hover:shadow-2xl
    ">

    {{-- Background Gradient --}}
    <div
        class="
            absolute
            inset-0
            bg-gradient-to-br
            {{ $gradient ?? 'from-indigo-500/10 to-cyan-500/5' }}
            opacity-80
        ">
    </div>

    {{-- Glow --}}
    <div
        class="
            absolute
            right-4
top-4
            h-32
            w-32
            rounded-full
            bg-white/30
            blur-3xl
            transition-all
            duration-500
            group-hover:scale-125
        ">
    </div>

    <div class="relative z-10">

        {{-- Header --}}
        <div class="flex items-start justify-between gap-6">

    <div class="flex-1">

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
                        mt-4
                        text-4xl
                        font-black
                        tracking-tight
                        text-slate-800
                    ">

                    Rp {{ number_format($amount,0,',','.') }}

                </h2>

            </div>

            {{-- Icon --}}
            <div
                class="
                    flex
                    h-14
                    w-14
                    shrink-0
                    items-center
                    justify-center
                    rounded-2xl
                    {{ $iconBackground }}
                    shadow-lg
                    transition-all
                    duration-300
                    group-hover:rotate-6
                    group-hover:scale-110
                ">

                {!! $icon !!}

            </div>

        </div>

        {{-- Progress --}}
        <div class="mt-8">

            <div
                class="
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

        {{-- Footer --}}
        <div
            class="
                mt-6
                flex
                items-center
                justify-between
            ">

            <span
                class="
                    inline-flex
                    items-center
                    gap-2
                    rounded-full
                    bg-green-100
                    px-3
                    py-1
                    text-xs
                    font-bold
                    text-green-700
                ">

                <span
                    class="
                        h-2
                        w-2
                        rounded-full
                        bg-green-500
                        animate-pulse
                    ">
                </span>

                Active

            </span>

            <span
                class="
                    text-xs
                    text-slate-500
                ">

                Updated just now

            </span>

        </div>

    </div>

</div>