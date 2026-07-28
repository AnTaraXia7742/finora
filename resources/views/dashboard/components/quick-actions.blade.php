<section class="mb-10">

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-6">

        {{-- Add Income --}}
        <a href="{{ route('transactions.create') }}"
           class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white/80 backdrop-blur-xl p-6 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-green-400 hover:shadow-2xl hover:shadow-green-200/40">

            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-green-100 transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">

                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="2"
                     stroke="currentColor"
                     class="h-7 w-7 text-green-600">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 4.5v15m7.5-7.5h-15"/>

                </svg>

            </div>

            <h3 class="mt-5 font-bold text-slate-800">
                Add Income
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Record new income
            </p>

        </a>

        {{-- Add Expense --}}
        <a href="{{ route('transactions.create') }}"
           class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white/80 backdrop-blur-xl p-6 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-red-400 hover:shadow-2xl hover:shadow-red-200/40">

            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-red-100 transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">

                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="2"
                     stroke="currentColor"
                     class="h-7 w-7 text-red-600">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M19.5 12h-15"/>

                </svg>

            </div>

            <h3 class="mt-5 font-bold text-slate-800">
                Add Expense
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Record new expense
            </p>

        </a>

        {{-- Add Saving --}}
        <a href="{{ route('transactions.create') }}"
           class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white/80 backdrop-blur-xl p-6 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-blue-400 hover:shadow-2xl hover:shadow-blue-200/40">

            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">

                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="2"
                     stroke="currentColor"
                     class="h-7 w-7 text-blue-600">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 6v12m6-6H6"/>

                </svg>

            </div>

            <h3 class="mt-5 font-bold text-slate-800">
                Add Saving
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Record new saving
            </p>

        </a>

        {{-- Reports --}}
        <a href="{{ route('reports.index') }}"
           class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white/80 backdrop-blur-xl p-6 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-indigo-400 hover:shadow-2xl hover:shadow-indigo-200/40">

            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">

                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="2"
                     stroke="currentColor"
                     class="h-7 w-7 text-indigo-600">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M3 3v18h18"/>

                </svg>

            </div>

            <h3 class="mt-5 font-bold text-slate-800">
                Reports
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Financial reports
            </p>

        </a>

        {{-- Export --}}
        <button
            class="group relative overflow-hidden rounded-3xl border border-slate-200 bg-white/80 backdrop-blur-xl p-6 text-left shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-amber-400 hover:shadow-2xl hover:shadow-amber-200/40">

            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 transition-all duration-300 group-hover:scale-110 group-hover:rotate-6">

                📤

            </div>

            <h3 class="mt-5 font-bold text-slate-800">
                Export
            </h3>

            <p class="mt-2 text-sm text-slate-500">
                Export your data
            </p>

        </button>

        {{-- AI --}}
        <button
            disabled
            class="rounded-3xl border border-violet-200 bg-gradient-to-br from-violet-50 to-indigo-50 p-6 text-left opacity-80">

            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100">

                🤖

            </div>

            <h3 class="mt-5 font-bold text-slate-800">
                AI Insight
            </h3>

            <span class="mt-3 inline-block rounded-full bg-violet-100 px-3 py-1 text-xs font-semibold text-violet-700">
                Coming Soon
            </span>

        </button>

    </div>

</section>