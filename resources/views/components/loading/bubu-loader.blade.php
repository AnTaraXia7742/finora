<div
    id="finora-loader"
    class="
        fixed
        inset-0
        z-[99999]
        flex
        items-center
        justify-center
        bg-white/90
        backdrop-blur-md
        transition-all
        duration-500
    "
>

    <div class="text-center">

        {{-- Logo --}}
        <h1
            class="
                text-4xl
                font-black
                tracking-wide
                text-indigo-600
            "
        >

            Finora

        </h1>

        <p
            class="
                mt-2
                text-slate-500
            "
        >

            Smart Personal Finance

        </p>

        {{-- GIF --}}
<img
    src="{{ asset('images/loading/bubu-walking.gif') }}"
    alt="Bubu Walking"
    class="mx-auto mt-8 w-44"
>

        {{-- Loading Text --}}
        <h2
            id="loading-text"
            class="
                mt-8
                text-xl
                font-semibold
                text-slate-700
            "
        >

            Preparing your dashboard...

        </h2>

        <p
            class="
                mt-2
                text-sm
                text-slate-500
            "
        >

            Please wait a moment...

        </p>

        {{-- Progress --}}
        <div
            class="
                mx-auto
                mt-8
                h-3
                w-72
                overflow-hidden
                rounded-full
                bg-slate-200
            "
        >

            <div
                class="
                    h-full
                    w-1/2
                    rounded-full
                    bg-gradient-to-r
                    from-indigo-500
                    via-cyan-500
                    to-indigo-500
                    animate-pulse
                "
            ></div>

        </div>

    </div>

</div>

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', () => {

    const loader = document.getElementById('finora-loader');

    const text = document.getElementById('loading-text');

    const messages = [

        'Preparing your dashboard...',

        'Loading transactions...',

        'Analyzing your spending...',

        'Generating AI Insight...',

        'Almost ready...'

    ];

    let index = 0;

    const interval = setInterval(() => {

        index++;

        if(index < messages.length){

            text.textContent = messages[index];

        }

    },1200);

    window.addEventListener('load', () => {

        clearInterval(interval);

        setTimeout(() => {

            loader.classList.add(

                'opacity-0',

                'pointer-events-none'

            );

            setTimeout(() => {

                loader.remove();

            },500);

        },400);

    });

});

</script>

@endpush