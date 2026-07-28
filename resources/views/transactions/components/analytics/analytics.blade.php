<section class="space-y-8">

    <div>

        <h2 class="text-2xl font-bold text-slate-800">
            Financial Analytics
        </h2>

        <p class="mt-1 text-slate-500">
            Financial insight generated from your transactions.
        </p>

    </div>

    {{-- Row 1 --}}
    <div
    class="
        grid
        gap-6
        grid-cols-1
        lg:grid-cols-2
        xl:grid-cols-3
        items-start
    "
>

        <div class="lg:col-span-2">

            @include('transactions.components.analytics.monthly-chart')

        </div>

        <div>

            @include('transactions.components.analytics.category-chart')

        </div>

    </div>

    {{-- Row 2 --}}
    @include('transactions.components.analytics.last30')

    {{-- Row 3 --}}
    @include('transactions.components.analytics.health')

    {{-- Row 4 --}}
    @include('transactions.components.analytics.ai-insight')

</section>