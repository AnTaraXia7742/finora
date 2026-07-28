<x-app-layout>

    <x-slot name="header">

    <x-ui.page-header

        title="Dashboard"

        :subtitle="'Welcome back, '.Auth::user()->name.' 👋'"

    />

</x-slot>

    <div
class="
mx-auto
w-full
max-w-7xl
space-y-8
py-8
">

        @include('dashboard.components.hero')

        @include('dashboard.components.summary-cards')

        @include('dashboard.components.quick-actions')

        @include('dashboard.components.analytics')

        @include('dashboard.components.financial-health')

        @include('dashboard.components.smart-overview')

        @include('dashboard.components.recent-transactions')

    </div>

    @include('dashboard.components.scripts')

</x-app-layout>