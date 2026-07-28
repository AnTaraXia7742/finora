<section
    class="
        rounded-3xl
        border
        border-dashed
        border-slate-300
        bg-white
        px-8
        py-20
        text-center
        shadow-sm
    "
>

    {{-- Illustration --}}
    <div
        class="
            mx-auto
            flex
            h-24
            w-24
            items-center
            justify-center
            rounded-full
            bg-indigo-100
        "
    >

        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-12 w-12 text-indigo-600"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
        >

            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.8"
                d="M9 17v-6h13M9 7V3H3v18h18v-4"
            />

        </svg>

    </div>

    {{-- Title --}}
    <h2
        class="
            mt-8
            text-3xl
            font-bold
            text-slate-800
        "
    >

        No Results Found

We couldn't find any transaction
matching your filters.

[ Clear Filter ]

    </h2>

    {{-- Description --}}
    <p
        class="
            mx-auto
            mt-4
            max-w-lg
            text-slate-500
            leading-7
        "
    >

        Your financial history is still empty.

        Start recording your income, expenses,
        and savings to unlock analytics,
        financial insights, and AI recommendations.

    </p>

    {{-- Button --}}
    <div class="mt-10">

        <a
            href="{{ route('transactions.create') }}"
            class="
                inline-flex
                items-center
                gap-3
                rounded-2xl
                bg-indigo-600
                px-7
                py-4
                font-semibold
                text-white
                shadow-lg
                transition
                duration-300
                hover:-translate-y-1
                hover:bg-indigo-700
            "
        >

            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
            >

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 4v16m8-8H4"
                />

            </svg>

            Create First Transaction

        </a>

    </div>

</section>