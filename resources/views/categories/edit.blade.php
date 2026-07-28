<x-app-layout>

    <x-slot name="header">

        <x-ui.page-header
            title="Edit Category"
            subtitle="Update your financial category"
        />

    </x-slot>

    <div class="mx-auto max-w-7xl py-8">

        <div
            class="
                grid
                gap-8
                lg:grid-cols-3
            "
        >

            {{-- Form --}}
            <div
                class="
                    lg:col-span-2
                "
            >

                @include('categories.components.form')

            </div>

            {{-- Preview --}}
            <div>

                @include('categories.components.preview-card')

            </div>

        </div>

    </div>

    @include('categories.components.scripts')

</x-app-layout>