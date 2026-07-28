<x-app-layout>

    <x-slot name="header">

        <x-ui.page-header
            title="Categories"
            subtitle="Organize your financial categories"
        />

    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 py-8">

        {{-- Dashboard --}}
        @include('categories.components.dashboard')

        {{-- Filter --}}
        @include('categories.components.filter-bar')

        {{-- Category List --}}
        @include('categories.components.card-list')

        {{-- Floating Action --}}
        @include('categories.components.floating-action')

    </div>

</x-app-layout>