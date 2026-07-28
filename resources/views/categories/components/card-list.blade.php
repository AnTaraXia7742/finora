<section class="space-y-6">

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
                Category List
            </h2>

            <p
                class="
                    mt-1
                    text-slate-500
                "
            >
                Manage all categories.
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
            "
        >
            {{ $categories->total() }} Categories
        </div>

    </div>

    <div
        class="
            grid
            gap-6
            md:grid-cols-2
            xl:grid-cols-3
        "
    >

        @forelse($categories as $category)

            @include(
                'categories.components.category-card',
                [
                    'category'=>$category
                ]
            )

        @empty

            @include(
                'categories.components.empty-state'
            )

        @endforelse

    </div>

    @include(
        'categories.components.pagination'
    )

</section>