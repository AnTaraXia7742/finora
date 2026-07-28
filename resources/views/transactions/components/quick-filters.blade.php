@php

$chips = [

    [
        'label' => 'All',
        'url' => route('transactions.index'),
        'active' => !request()->hasAny(['type', 'period']),
    ],

    [
        'label' => 'Income',
        'url' => route('transactions.index', ['type' => 'income']),
        'active' => request('type') === 'income',
    ],

    [
        'label' => 'Expense',
        'url' => route('transactions.index', ['type' => 'expense']),
        'active' => request('type') === 'expense',
    ],

    [
        'label' => 'Saving',
        'url' => route('transactions.index', ['type' => 'saving']),
        'active' => request('type') === 'saving',
    ],

    [
        'label' => 'Today',
        'url' => route('transactions.index', ['period' => 'today']),
        'active' => request('period') === 'today',
    ],

    [
        'label' => 'This Week',
        'url' => route('transactions.index', ['period' => 'week']),
        'active' => request('period') === 'week',
    ],

    [
        'label' => 'This Month',
        'url' => route('transactions.index', ['period' => 'month']),
        'active' => request('period') === 'month',
    ],

];

@endphp

<section>

    <div class="flex flex-wrap gap-3">

        @foreach($chips as $chip)

            <a
                href="{{ $chip['url'] }}"
                class="
                    rounded-full
                    px-5
                    py-2.5
                    text-sm
                    font-semibold
                    transition-all
                    duration-300

                    {{ $chip['active']
                        ? 'bg-indigo-600 text-white shadow-lg'
                        : 'border border-slate-300 bg-white text-slate-600 hover:border-indigo-400 hover:text-indigo-600'
                    }}
                "
            >

                {{ $chip['label'] }}

            </a>

        @endforeach

    </div>

</section>