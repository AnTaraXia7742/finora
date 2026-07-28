<section
    class="
    mt-10
    overflow-hidden
    rounded-3xl
    border
    border-slate-200
    bg-white/80
    backdrop-blur-xl
    shadow-sm
">

    {{-- Header --}}
    <div
        class="
        flex
        items-center
        justify-between
        border-b
        border-slate-100
        px-8
        py-6
    ">

        <div>

            <h2
                class="
                text-xl
                font-bold
                text-slate-800
            ">
                Recent Transactions
            </h2>

            <p
                class="
                mt-1
                text-sm
                text-slate-500
            ">
                Latest financial activities
            </p>

        </div>

        <a
            href="{{ route('transactions.index') }}"
            class="
            rounded-xl
            bg-slate-100
            px-4
            py-2
            text-sm
            font-semibold
            text-slate-600
            transition-all
            duration-300
            hover:bg-indigo-600
            hover:text-white
        ">
            View All
        </a>

    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">

        <table
            class="
            min-w-full
            divide-y
            divide-slate-200
        ">

            @include('dashboard.components.table-header')

            <tbody class="divide-y divide-slate-100">

                @forelse($recentTransactions as $transaction)

                    <tr
                        class="
                        group
                        transition-all
                        duration-300
                        hover:bg-indigo-50/60
                    ">

                        {{-- Title --}}
                        <td class="px-6 py-5">

                            <p
                                class="
                                font-semibold
                                text-slate-800
                            ">
                                {{ $transaction->title }}
                            </p>

                        </td>

                        {{-- Category --}}
                        <td class="px-6 py-5">

                            <div
                                class="
                                flex
                                items-center
                                justify-center
                                gap-3
                            ">

                                <div
                                    class="
                                    flex
                                    h-10
                                    w-10
                                    items-center
                                    justify-center
                                    rounded-xl
                                    bg-indigo-100
                                    font-bold
                                    text-indigo-700
                                ">

                                    {{ strtoupper(substr($transaction->category->name,0,1)) }}

                                </div>

                                <span
                                    class="
                                    font-medium
                                    text-slate-700
                                ">

                                    {{ $transaction->category->name }}

                                </span>

                            </div>

                        </td>

                        {{-- Type --}}
                        <td class="px-6 py-5 text-center">

                            <span
                                class="
                                inline-flex
                                rounded-full
                                px-3
                                py-1
                                text-xs
                                font-bold

                                @if($transaction->type=='income')

                                    bg-green-100 text-green-700

                                @elseif($transaction->type=='expense')

                                    bg-red-100 text-red-700

                                @else

                                    bg-blue-100 text-blue-700

                                @endif
                            ">

                                {{ ucfirst($transaction->type) }}

                            </span>

                        </td>

                        {{-- Amount --}}
                        <td
                            class="
                            px-6
                            py-5
                            text-right
                            text-lg
                            font-bold

                            @if($transaction->type=='income')

                                text-green-600

                            @elseif($transaction->type=='expense')

                                text-red-600

                            @else

                                text-blue-600

                            @endif
                        ">

                            Rp {{ number_format($transaction->amount,0,',','.') }}

                        </td>

                        {{-- Date --}}
                        <td
                            class="
                            px-6
                            py-5
                            text-center
                            text-slate-500
                        ">

                            {{ $transaction->transaction_date->format('d M Y') }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="5"
                            class="py-20"
                        >

                            <div
                                class="
                                flex
                                flex-col
                                items-center
                                justify-center
                            ">

                                <div
                                    class="
                                    mb-5
                                    flex
                                    h-24
                                    w-24
                                    items-center
                                    justify-center
                                    rounded-full
                                    bg-slate-100
                                    text-5xl
                                ">
                                    📄
                                </div>

                                <h3
                                    class="
                                    text-xl
                                    font-bold
                                    text-slate-700
                                ">
                                    No Transactions Yet
                                </h3>

                                <p
                                    class="
                                    mt-3
                                    text-slate-500
                                ">
                                    Start recording your first financial activity.
                                </p>

                                <a
                                    href="{{ route('transactions.create') }}"
                                    class="
                                    mt-6
                                    rounded-xl
                                    bg-indigo-600
                                    px-6
                                    py-3
                                    font-semibold
                                    text-white
                                    transition
                                    hover:bg-indigo-700
                                ">
                                    Add Transaction
                                </a>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>