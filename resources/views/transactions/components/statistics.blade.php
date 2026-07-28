<section class="grid gap-5 md:grid-cols-4">

    <div class="rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-sm backdrop-blur-xl">

        <p class="text-sm text-slate-500">

            Today

        </p>

        <h2 class="mt-2 text-2xl font-black text-slate-800">

            Rp {{ number_format($transactions->where('transaction_date', today())->sum('amount'),0,',','.') }}

        </h2>

    </div>

    <div class="rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-sm backdrop-blur-xl">

        <p class="text-sm text-slate-500">

            This Week

        </p>

        <h2 class="mt-2 text-2xl font-black text-slate-800">

            Rp {{ number_format(
                $transactions
                    ->filter(fn($t)=>$t->transaction_date->isCurrentWeek())
                    ->sum('amount'),
                0,',','.'
            ) }}

        </h2>

    </div>

    <div class="rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-sm backdrop-blur-xl">

        <p class="text-sm text-slate-500">

            This Month

        </p>

        <h2 class="mt-2 text-2xl font-black text-slate-800">

            Rp {{ number_format(
                $transactions
                    ->filter(fn($t)=>$t->transaction_date->isCurrentMonth())
                    ->sum('amount'),
                0,',','.'
            ) }}

        </h2>

    </div>

    <div class="rounded-3xl border border-slate-200 bg-white/80 p-6 shadow-sm backdrop-blur-xl">

        <p class="text-sm text-slate-500">

            Average

        </p>

        <h2 class="mt-2 text-2xl font-black text-slate-800">

            Rp {{ number_format(
                $transactions->avg('amount') ?? 0,
                0,',','.'
            ) }}

        </h2>

    </div>

</section>