<section class="mt-10">

    <div class="grid gap-6 lg:grid-cols-2">

        {{-- Cash Flow --}}
        <div
            class="
                rounded-3xl
                border
                border-emerald-200
                bg-gradient-to-br
                from-emerald-50
                to-white
                p-6
                shadow-sm
            ">

            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-700">
                Cash Flow
            </p>

            <h3 class="mt-2 text-3xl font-black text-slate-800">
                Rp {{ number_format($income - $expense,0,',','.') }}
            </h3>

            <p class="mt-4 text-sm text-slate-500">
                Net income after deducting expenses.
            </p>

        </div>

        {{-- Total Transactions --}}
        <div
            class="
                rounded-3xl
                border
                border-indigo-200
                bg-gradient-to-br
                from-indigo-50
                to-white
                p-6
                shadow-sm
            ">

            <p class="text-sm font-semibold uppercase tracking-wide text-indigo-700">
                Transactions
            </p>

            <h3 class="mt-2 text-3xl font-black text-slate-800">
                {{ $recentTransactions->count() }}
            </h3>

            <p class="mt-4 text-sm text-slate-500">
                Latest transactions displayed on dashboard.
            </p>

        </div>

        {{-- Income --}}
        <div
            class="
                rounded-3xl
                border
                border-green-200
                bg-gradient-to-br
                from-green-50
                to-white
                p-6
                shadow-sm
            ">

            <p class="text-sm font-semibold uppercase tracking-wide text-green-700">
                Income
            </p>

            <h3 class="mt-2 text-3xl font-black text-green-600">
                Rp {{ number_format($income,0,',','.') }}
            </h3>

            <p class="mt-4 text-sm text-slate-500">
                Total recorded income.
            </p>

        </div>

        {{-- Expense --}}
        <div
            class="
                rounded-3xl
                border
                border-red-200
                bg-gradient-to-br
                from-red-50
                to-white
                p-6
                shadow-sm
            ">

            <p class="text-sm font-semibold uppercase tracking-wide text-red-700">
                Expense
            </p>

            <h3 class="mt-2 text-3xl font-black text-red-600">
                Rp {{ number_format($expense,0,',','.') }}
            </h3>

            <p class="mt-4 text-sm text-slate-500">
                Total recorded expenses.
            </p>

        </div>

    </div>

</section>