<section
    class="
        rounded-3xl
        border
        border-slate-200
        bg-white/80
        p-6
        shadow-sm
        backdrop-blur-xl
    "
>

    <form
        action="{{ route('transactions.index') }}"
        method="GET"
        class="grid gap-5 lg:grid-cols-5"
    >

        {{-- Search --}}
        <div class="lg:col-span-2">

            <label
                class="
                    mb-2
                    block
                    text-sm
                    font-semibold
                    text-slate-600
                "
            >

                Search

            </label>

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search transaction..."
                class="
                    w-full
                    rounded-2xl
                    border-slate-300
                    focus:border-indigo-500
                    focus:ring-indigo-500
                "
            >

        </div>

        {{-- Type --}}
        <div>

            <label
                class="
                    mb-2
                    block
                    text-sm
                    font-semibold
                    text-slate-600
                "
            >

                Type

            </label>

            <select
                name="type"
                class="
                    w-full
                    rounded-2xl
                    border-slate-300
                    focus:border-indigo-500
                    focus:ring-indigo-500
                "
            >

                <option value="">All</option>

                <option
                    value="income"
                    @selected(request('type')=='income')
                >

                    Income

                </option>

                <option
                    value="expense"
                    @selected(request('type')=='expense')
                >

                    Expense

                </option>

                <option
                    value="saving"
                    @selected(request('type')=='saving')
                >

                    Saving

                </option>

            </select>

        </div>

        {{-- Category --}}
        <div>

            <label
                class="
                    mb-2
                    block
                    text-sm
                    font-semibold
                    text-slate-600
                "
            >

                Category

            </label>

            <select
                name="category"
                class="
                    w-full
                    rounded-2xl
                    border-slate-300
                    focus:border-indigo-500
                    focus:ring-indigo-500
                "
            >

                <option value="">All</option>

                @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        @selected(request('category')==$category->id)
                    >

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

        </div>

        {{-- Date --}}
        <div>

            <label
                class="
                    mb-2
                    block
                    text-sm
                    font-semibold
                    text-slate-600
                "
            >

                Date

            </label>

            <input
                type="date"
                name="date"
                value="{{ request('date') }}"
                class="
                    w-full
                    rounded-2xl
                    border-slate-300
                    focus:border-indigo-500
                    focus:ring-indigo-500
                "
            >

        </div>

        {{-- Buttons --}}
        <div
            class="
                flex
                items-end
                gap-3
                lg:col-span-5
            "
        >

            <button
                type="submit"
                class="
                    rounded-xl
                    bg-indigo-600
                    px-6
                    py-3
                    font-semibold
                    text-white
                    transition
                    hover:bg-indigo-700
                "
            >

                Apply Filter

            </button>

            <a
                href="{{ route('transactions.index') }}"
                class="
                    rounded-xl
                    border
                    border-slate-300
                    px-6
                    py-3
                    font-semibold
                    text-slate-600
                    transition
                    hover:bg-slate-100
                "
            >

                Reset

            </a>

        </div>

    </form>

</section>