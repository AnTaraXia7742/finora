<form
    action="{{ isset($category)
        ? route('categories.update', $category)
        : route('categories.store') }}"
    method="POST"
    class="
        rounded-3xl
        border
        border-slate-200
        bg-white/80
        backdrop-blur-xl
        p-8
        shadow-sm
    "
>

    @csrf

    @isset($category)
        @method('PUT')
    @endisset

    {{-- Form Fields --}}
    @include('categories._form')

    {{-- Buttons --}}
    <div class="mt-8 flex gap-4">

        <button
            type="submit"
            class="
                rounded-2xl
                bg-indigo-600
                px-6
                py-3
                font-semibold
                text-white
                transition
                hover:bg-indigo-700
            "
        >
            {{ isset($category) ? 'Update Category' : 'Create Category' }}
        </button>

        <a
            href="{{ route('categories.index') }}"
            class="
                rounded-2xl
                border
                border-slate-300
                px-6
                py-3
                font-semibold
                text-slate-700
                transition
                hover:bg-slate-100
            "
        >
            Cancel
        </a>

    </div>

</form>