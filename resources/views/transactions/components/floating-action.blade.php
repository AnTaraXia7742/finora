<div
    x-data="{ open:false }"
    class="fixed bottom-8 right-8 z-50"
>

    {{-- Actions --}}
    <div
        x-show="open"
        x-transition
        class="
            mb-4
            flex
            flex-col
            items-end
            gap-3
        "
    >

        {{-- Add Transaction --}}
        <a
            href="{{ route('transactions.create') }}"
            class="
                flex
                items-center
                gap-3
                rounded-2xl
                bg-white
                px-5
                py-3
                shadow-lg
                border
                border-slate-200
                hover:border-indigo-400
                hover:shadow-xl
                transition-all
            "
        >

            <span class="text-lg">

                ➕

            </span>

            <span
                class="
                    text-sm
                    font-semibold
                    text-slate-700
                "
            >

                Add Transaction

            </span>

        </a>

        {{-- Add Category --}}
        <a
            href="{{ route('categories.create') }}"
            class="
                flex
                items-center
                gap-3
                rounded-2xl
                bg-white
                px-5
                py-3
                shadow-lg
                border
                border-slate-200
                hover:border-indigo-400
                hover:shadow-xl
                transition-all
            "
        >

            <span>

                📂

            </span>

            <span
                class="
                    text-sm
                    font-semibold
                    text-slate-700
                "
            >

                Add Category

            </span>

        </a>

        {{-- Reports --}}
        <a
            href="{{ route('dashboard') }}"
            class="
                flex
                items-center
                gap-3
                rounded-2xl
                bg-white
                px-5
                py-3
                shadow-lg
                border
                border-slate-200
                hover:border-indigo-400
                hover:shadow-xl
                transition-all
            "
        >

            <span>

                📊

            </span>

            <span
                class="
                    text-sm
                    font-semibold
                    text-slate-700
                "
            >

                Reports

            </span>

        </a>

    </div>

    {{-- Main Button --}}
    <button
        @click="open = !open"
        class="
            flex
            h-16
            w-16
            items-center
            justify-center
            rounded-full
            bg-gradient-to-r
            from-indigo-600
            to-cyan-500
            text-3xl
            text-white
            shadow-2xl
            transition-all
            duration-300
            hover:scale-110
        "
    >

        <span x-show="!open">

            +

        </span>

        <span x-show="open">

            ✕

        </span>

    </button>

</div>