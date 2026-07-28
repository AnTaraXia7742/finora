<div
    x-data="{ open:false }"
    class="relative"
>

    {{-- Trigger --}}
<button
    type="button"
    @click="
        open = !open;
        $dispatch('dropdown-open');
    "

        class="
            flex
            h-11
            w-11
            items-center
            justify-center
            rounded-xl
            bg-slate-100
            text-slate-600
            transition-all
            duration-300
            hover:bg-indigo-600
            hover:text-white
        "
    >

        <svg
            xmlns="http://www.w3.org/2000/svg"
            class="h-5 w-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
        >

            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 6h.01M12 12h.01M12 18h.01"
            />

        </svg>

    </button>

    {{-- Dropdown --}}
    <div

        x-show="open"

        x-cloak

        x-transition:enter="transition ease-out duration-200"

        x-transition:enter-start="opacity-0 scale-95"

        x-transition:enter-end="opacity-100 scale-100"

        x-transition:leave="transition ease-in duration-150"

        x-transition:leave-start="opacity-100 scale-100"

        x-transition:leave-end="opacity-0 scale-95"

        @click.outside="open=false"

class="
    absolute
    right-0
    top-full
    mt-2
    z-[9999]
    w-60
    min-h-[180px]
    overflow-visible
    rounded-2xl
    border
    border-slate-200
    bg-white
    shadow-2xl
"

    >

{{-- View --}}
<a
    href="{{ route('transactions.show', $transaction) }}"
    class="block px-5 py-3 hover:bg-indigo-50"
>
    👁️ View Detail
</a>

{{-- Edit --}}
<a
    href="{{ route('transactions.edit', $transaction) }}"
    class="block px-5 py-3 hover:bg-amber-50"
>
    ✏️ Edit
</a>

<hr>


<form
    action="{{ route('transactions.destroy', $transaction) }}"
    method="POST"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="block w-full bg-red-500 p-3 text-left text-white"
    >
        DELETE
    </button>
</form>

    </div>

</div>