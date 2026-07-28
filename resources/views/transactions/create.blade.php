<x-app-layout>

    <x-slot name="header">

        <x-ui.page-header
            title="Create Transaction"
            subtitle="Record your financial activity"
        />

    </x-slot>

    <div class="mx-auto max-w-7xl py-8">

        <div class="grid gap-8 xl:grid-cols-3">

            <div class="space-y-8 xl:col-span-2">

                @include('transactions.components.form')

            </div>

            <div class="space-y-8">

                @include('transactions.components.amount-preview')

                @include('transactions.components.upload-card')

            </div>

        </div>

    </div>


</x-app-layout>