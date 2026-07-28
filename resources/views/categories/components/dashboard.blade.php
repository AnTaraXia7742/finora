<section class="space-y-6">

    <div>

        <h2
            class="text-2xl font-bold text-slate-800"
        >
            Categories
        </h2>

        <p class="mt-1 text-slate-500">
            Organize your financial categories.
        </p>

    </div>

    <div
        class="
            grid
            gap-6
            sm:grid-cols-2
            xl:grid-cols-5
        "
    >

        @include('categories.components.stat-card',[
            'title'=>'Total',
            'value'=>$totalCategories,
            'color'=>'indigo'
        ])

        @include('categories.components.stat-card',[
            'title'=>'Income',
            'value'=>$totalIncome,
            'color'=>'green'
        ])

        @include('categories.components.stat-card',[
            'title'=>'Expense',
            'value'=>$totalExpense,
            'color'=>'red'
        ])

        @include('categories.components.stat-card',[
            'title'=>'Saving',
            'value'=>$totalSaving,
            'color'=>'blue'
        ])

        @include('categories.components.stat-card',[
            'title'=>'Active',
            'value'=>$activeCategories,
            'color'=>'emerald'
        ])

    </div>

</section>