<x-app-layout>

    <x-slot name="header">

        <x-ui.page-header
            title="Transactions"
            subtitle="Manage all your financial activities"
        />

    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 py-8">

        @include('transactions.components.summary')

        @include('transactions.components.analytics.analytics')

        @include('transactions.components.statistics')

        @include('transactions.components.filters')

        @include('transactions.components.smart-stats')

        @include('transactions.components.card-list')

        @include('transactions.components.pagination')

        @include('transactions.components.floating-action')

    </div>

    @include('transactions.components.scripts')

</x-app-layout>