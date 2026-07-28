<section class="mb-8">

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">

        @include('transactions.components.stat-card',[
            'title'=>'Income',
            'value'=>'Rp '.number_format($income,0,',','.'),
            'gradient'=>'from-green-500/10 to-emerald-400/5',
            'iconBackground'=>'bg-green-100',
            'icon'=>'💰'
        ])

        @include('transactions.components.stat-card',[
            'title'=>'Expense',
            'value'=>'Rp '.number_format($expense,0,',','.'),
            'gradient'=>'from-red-500/10 to-pink-500/5',
            'iconBackground'=>'bg-red-100',
            'icon'=>'💸'
        ])

        @include('transactions.components.stat-card',[
            'title'=>'Saving',
            'value'=>'Rp '.number_format($saving,0,',','.'),
            'gradient'=>'from-blue-500/10 to-cyan-400/5',
            'iconBackground'=>'bg-blue-100',
            'icon'=>'🏦'
        ])

        @include('transactions.components.stat-card',[
            'title'=>'Transactions',
            'value'=>$transactions->count(),
            'gradient'=>'from-indigo-500/10 to-violet-400/5',
            'iconBackground'=>'bg-indigo-100',
            'icon'=>'📄'
        ])

    </div>

</section>