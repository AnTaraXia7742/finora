<section
    class="
        grid
        gap-5
        grid-cols-1
        sm:grid-cols-2
        xl:grid-cols-5
    "
>

    {{-- Total Result --}}
    <div
        class="
            rounded-3xl
            border
            border-slate-200
            bg-white/80
            p-6
            backdrop-blur-xl
        "
    >

        <p class="text-sm text-slate-500">

            Showing

        </p>

        <h2
            class="
                mt-3
                text-3xl
                font-black
                text-indigo-600
            "
        >

            {{ $transactions->total() }}

        </h2>

        <p class="mt-2 text-sm text-slate-500">

            Transactions

        </p>

    </div>

    {{-- Income --}}
    <div
        class="
            rounded-3xl
            border
            border-green-100
            bg-green-50
            p-6
        "
    >

        <p class="text-sm text-green-700">

            Income

        </p>

        <h2
            class="
                mt-3
                text-2xl
                font-black
                text-green-600
            "
        >

            Rp {{ number_format($income,0,',','.') }}

        </h2>

    </div>

    {{-- Expense --}}
    <div
        class="
            rounded-3xl
            border
            border-red-100
            bg-red-50
            p-6
        "
    >

        <p class="text-sm text-red-700">

            Expense

        </p>

        <h2
            class="
                mt-3
                text-2xl
                font-black
                text-red-600
            "
        >

            Rp {{ number_format($expense,0,',','.') }}

        </h2>

    </div>

    {{-- Balance --}}
    <div
        class="
            rounded-3xl
            border
            border-indigo-100
            bg-indigo-50
            p-6
        "
    >

        <p class="text-sm text-indigo-700">

            Balance

        </p>

        <h2
            class="
                mt-3
                text-2xl
                font-black

{{ $availableBalance >= 0
    ? 'text-indigo-600'
    : 'text-red-600'
}}
            "
        >

            Rp {{ number_format($availableBalance,0,',','.') }}

        </h2>

    </div>

<div class="rounded-3xl bg-white p-6 shadow">

    <p class="text-sm text-slate-500">
        Net Worth
    </p>

    <h2
        class="
            mt-3
            text-2xl
            font-black
            {{ $netWorth >= 0
                ? 'text-emerald-600'
                : 'text-red-600'
            }}
        "
    >

        Rp {{ number_format($netWorth,0,',','.') }}

    </h2>

</div>
    
</section>