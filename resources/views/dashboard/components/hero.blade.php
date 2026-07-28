<div
    class="mb-8 overflow-hidden rounded-3xl
    bg-gradient-to-r
    from-indigo-600
    via-indigo-500
    to-cyan-500
    p-10
    text-white
    shadow-xl">

    <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">

        <div>

            <p class="text-indigo-100">
                Welcome back 👋
            </p>

            <h1 class="mt-2 text-4xl font-bold">
                {{ Auth::user()->name }}
            </h1>

            <p class="mt-5 max-w-xl text-indigo-100">

                Manage your finances,
                monitor your cash flow,
                and make smarter financial
                decisions with Finora.

            </p>

            
        </div>

        <div
            class="rounded-3xl
            bg-white/20
            p-8
            backdrop-blur-md">

            <p class="text-indigo-100">

                Current Balance

            </p>

            <h2 class="mt-2 text-5xl font-bold">

                Rp {{ number_format($balance,0,',','.') }}

            </h2>

<div class="mt-6">

    <div class="flex items-center gap-2">

        <span
            class="h-3 w-3 rounded-full bg-green-400 animate-pulse">
        </span>

        <span class="text-sm text-indigo-100">

            Live Financial Status

        </span>

    </div>

    <p class="mt-3 text-sm text-indigo-100">

        Last updated:

        {{ now()->format('d M Y H:i') }}

    </p>

</div>

        </div>

    </div>

</div>