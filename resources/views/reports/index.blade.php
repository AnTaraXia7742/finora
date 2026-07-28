<x-app-layout>

    <x-slot name="header">

        <h2 class="text-3xl font-bold text-slate-800">

            Financial Report

        </h2>

    </x-slot>

    <div class="mx-auto max-w-7xl py-8">

<form
    method="GET"
    action="{{ route('reports.index') }}"
    class="mb-6 rounded-2xl bg-white p-6 shadow">

    <div class="grid gap-4 md:grid-cols-5">

        <input
            type="date"
            name="from"
            value="{{ request('from') }}"
            class="rounded-lg border-gray-300">

        <input
            type="date"
            name="until"
            value="{{ request('until') }}"
            class="rounded-lg border-gray-300">

        <select
            name="type"
            class="rounded-lg border-gray-300">

            <option value="">All Type</option>

            <option
                value="income"
                @selected(request('type')=='income')>

                Income

            </option>

            <option
                value="expense"
                @selected(request('type')=='expense')>

                Expense

            </option>

            <option
                value="saving"
                @selected(request('type')=='saving')>

                Saving

            </option>

        </select>

        <select
            name="category"
            class="rounded-lg border-gray-300">

            <option value="">

                All Category

            </option>

            @foreach($categories as $category)

                <option
                    value="{{ $category->id }}"
                    @selected(request('category') == $category->id)>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

        <button
            type="submit"
            class="rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">

            Apply Filter

        </button>

    </div>

</form>


<div class="mb-6 flex flex-wrap gap-3">

    <a
        href="{{ route('reports.export.pdf', request()->query()) }}"
        class="rounded-lg bg-red-600 px-5 py-2 font-semibold text-white transition hover:bg-red-700">

        📄 Export PDF

    </a>

    <a
        href="{{ route('reports.export.excel', request()->query()) }}"
        class="rounded-lg bg-emerald-600 px-5 py-2 font-semibold text-white transition hover:bg-emerald-700">

        📊 Export Excel

    </a>

</div>

<div class="mb-6 grid gap-6 md:grid-cols-2 xl:grid-cols-4">

    <div class="rounded-2xl bg-green-50 p-6 shadow">

        <p class="text-sm text-green-600">

            Total Income

        </p>

        <h3 class="mt-2 text-3xl font-bold text-green-700">

            Rp {{ number_format($income,0,',','.') }}

        </h3>

    </div>

    <div class="rounded-2xl bg-red-50 p-6 shadow">

        <p class="text-sm text-red-600">

            Total Expense

        </p>

        <h3 class="mt-2 text-3xl font-bold text-red-700">

            Rp {{ number_format($expense,0,',','.') }}

        </h3>

    </div>

    <div class="rounded-2xl bg-blue-50 p-6 shadow">

        <p class="text-sm text-blue-600">

            Total Saving

        </p>

        <h3 class="mt-2 text-3xl font-bold text-blue-700">

            Rp {{ number_format($saving,0,',','.') }}

        </h3>

    </div>

    <div class="rounded-2xl bg-indigo-50 p-6 shadow">

        <p class="text-sm text-indigo-600">

            Balance

        </p>

        <h3 class="mt-2 text-3xl font-bold text-indigo-700">

            Rp {{ number_format($balance,0,',','.') }}

        </h3>

    </div>

</div>



        <div class="rounded-2xl bg-white p-6 shadow">

            <h3 class="text-xl font-bold">

                Report Module

            </h3>

            <p class="mt-3 text-slate-500">

                <div class="overflow-x-auto">

    <table class="min-w-full">

        <thead class="bg-slate-100">

            <tr>

                <th class="px-6 py-3 text-left">

                    Date

                </th>

                <th class="px-6 py-3 text-left">

                    Title

                </th>

                <th class="px-6 py-3 text-center">

                    Category

                </th>

                <th class="px-6 py-3 text-center">

                    Type

                </th>

                <th class="px-6 py-3 text-right">

                    Amount

                </th>

            </tr>

        </thead>

        <tbody>

            @forelse($transactions as $transaction)

                <tr class="border-t">

                    <td class="px-6 py-4">

                        {{ $transaction->transaction_date->format('d M Y') }}

                    </td>

                    <td class="px-6 py-4">

                        {{ $transaction->title }}

                    </td>

                    <td class="px-6 py-4 text-center">

                        {{ $transaction->category->name }}

                    </td>

                    <td class="px-6 py-4 text-center">

                        {{ ucfirst($transaction->type) }}

                    </td>

                    <td class="px-6 py-4 text-right font-semibold">

                        Rp {{ number_format($transaction->amount,0,',','.') }}

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="5"
                        class="py-10 text-center text-slate-500">

                        No transaction found.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div class="mt-6">

    {{ $transactions->links() }}

</div>

            </p>

        </div>

    </div>

</x-app-layout>