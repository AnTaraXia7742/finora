<div class="flex items-center gap-3">

    {{-- View --}}
    <a
        href="{{ route('categories.show',$category) }}"
        class="
            flex
            h-11
            w-11
            items-center
            justify-center
            rounded-2xl
            bg-sky-50
            text-sky-600
            transition-all
            duration-300
            hover:-translate-y-1
            hover:bg-sky-100
            hover:shadow-md
        "
        title="View"
    >

        <x-heroicon-o-eye class="h-5 w-5"/>

    </a>

    {{-- Edit --}}
    <a
        href="{{ route('categories.edit',$category) }}"
        class="
            flex
            h-11
            w-11
            items-center
            justify-center
            rounded-2xl
            bg-indigo-50
            text-indigo-600
            transition-all
            duration-300
            hover:-translate-y-1
            hover:bg-indigo-100
            hover:shadow-md
        "
        title="Edit"
    >

        <x-heroicon-o-pencil-square class="h-5 w-5"/>

    </a>

    {{-- Delete --}}
    <form
        action="{{ route('categories.destroy',$category) }}"
        method="POST"
        onsubmit="return confirm('Delete this category?')"
    >

        @csrf
        @method('DELETE')

        <button
            type="submit"
            class="
                flex
                h-11
                w-11
                items-center
                justify-center
                rounded-2xl
                bg-red-50
                text-red-600
                transition-all
                duration-300
                hover:-translate-y-1
                hover:bg-red-100
                hover:shadow-md
            "
            title="Delete"
        >

            <x-heroicon-o-trash class="h-5 w-5"/>

        </button>

    </form>

</div>