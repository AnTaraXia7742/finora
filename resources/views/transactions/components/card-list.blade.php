<section
    class="
        space-y-6
    "
>

    {{-- Header --}}
    <div
        class="
            flex
            items-center
            justify-between
        "
    >

        <div>

            <h2
                class="
                    text-2xl
                    font-bold
                    text-slate-800
                "
            >

                Transaction History

            </h2>

            <p
                class="
                    mt-1
                    text-sm
                    text-slate-500
                "
            >

                Your latest financial activities

            </p>

        </div>

        <div
            class="
                rounded-xl
                bg-slate-100
                px-4
                py-2
                text-sm
                font-semibold
                text-slate-600
            "
        >

            {{ $transactions->total() }} Transactions

        </div>

    </div>

    {{-- Transaction List --}}
    <div
        class="
            grid
            gap-5
        "
    >

        @forelse($transactions as $transaction)

            @include(
                'transactions.components.transaction-card',
                [
                    'transaction' => $transaction
                ]
            )

        @empty

            @include(
                'transactions.components.empty-state'
            )

        @endforelse

    </div>

    {{-- Pagination --}}
    @if($transactions->hasPages())

        @include(
            'transactions.components.pagination'
        )

    @endif

</section>