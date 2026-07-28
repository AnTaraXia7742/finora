<div
    class="grid gap-5 border-b border-slate-200 p-6 sm:grid-cols-2 xl:grid-cols-4">

    <div>

        <p class="text-sm text-slate-500">

            Total Income

        </p>

        <h3 class="mt-2 text-2xl font-bold text-green-600">

            Rp {{ number_format($income,0,',','.') }}

        </h3>

    </div>

    <div>

        <p class="text-sm text-slate-500">

            Total Expense

        </p>

        <h3 class="mt-2 text-2xl font-bold text-red-600">

            Rp {{ number_format($expense,0,',','.') }}

        </h3>

    </div>

    <div>

        <p class="text-sm text-slate-500">

            Saving

        </p>

        <h3 class="mt-2 text-2xl font-bold text-blue-600">

            Rp {{ number_format($saving,0,',','.') }}

        </h3>

    </div>

    <div>

        <p class="text-sm text-slate-500">

            Balance

        </p>

        <h3 class="mt-2 text-2xl font-bold text-indigo-600">

            Rp {{ number_format($balance,0,',','.') }}

        </h3>

    </div>

</div>