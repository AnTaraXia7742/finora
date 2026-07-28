<article
    class="
        rounded-3xl
        border
        border-slate-200
        bg-white/80
        p-6
        shadow-sm
        transition
        hover:-translate-y-1
        hover:shadow-xl
    "
>

    <div
        class="
            flex
            items-start
            justify-between
        "
    >

        <div
            class="
                flex
                items-center
                gap-4
            "
        >

            <div
                class="
                    h-14
                    w-14
                    rounded-2xl
                    border
                "
                style="background:{{ $category->color }}"
            >
            </div>

            <div>

                <h3
                    class="
                        text-lg
                        font-bold
                    "
                >
                    {{ $category->name }}
                </h3>

                <p
                    class="
                        mt-1
                        text-sm
                        text-slate-500
                    "
                >
                    {{ ucfirst($category->type) }}
                </p>

            </div>

        </div>

    </div>

    @if($category->description)

        <p
            class="
                mt-6
                text-sm
                text-slate-500
            "
        >
            {{ $category->description }}
        </p>

    @endif

    <div class="mt-6">

        @if($category->is_active)

            <span
                class="
                    rounded-full
                    bg-green-100
                    px-3
                    py-1
                    text-xs
                    font-bold
                    text-green-700
                "
            >
                Active
            </span>

        @else

            <span
                class="
                    rounded-full
                    bg-slate-100
                    px-3
                    py-1
                    text-xs
                    font-bold
                "
            >
                Inactive
            </span>

        @endif

    </div>
    
<div
    class="
        mt-6
        flex
        items-center
        justify-end
        gap-2
        border-t
        border-slate-200
        pt-4
    "
>

    {{-- View --}}
    <a
        href="{{ route('categories.show', $category) }}"
        class="
            rounded-xl
            p-2
            text-slate-600
            transition
            hover:bg-slate-100
        "
        title="View"
    >
        👁️
    </a>

    {{-- Edit --}}
    <a
        href="{{ route('categories.edit', $category) }}"
        class="
            rounded-xl
            p-2
            text-amber-600
            transition
            hover:bg-amber-50
        "
        title="Edit"
    >
        ✏️
    </a>

    {{-- Delete --}}
    <form
        action="{{ route('categories.destroy', $category) }}"
        method="POST"
        onsubmit="return confirm('Delete this category?')"
    >
        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="
                rounded-xl
                p-2
                text-red-600
                transition
                hover:bg-red-50
            "
            title="Delete"
        >
            🗑️
        </button>
    </form>

</div>

</article>