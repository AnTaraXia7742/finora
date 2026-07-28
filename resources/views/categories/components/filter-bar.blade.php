<form
    action="{{ route('categories.index') }}"
    method="GET"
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

    <div
        class="
            flex
            flex-col
            gap-4
            lg:flex-row
        "
    >

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search category..."
            class="
                flex-1
                rounded-2xl
                border
                border-slate-200
                px-5
                py-3
                focus:border-indigo-500
                focus:ring-indigo-200
            "
        >

        <select
            name="type"
            class="
                rounded-2xl
                border
                border-slate-200
                px-5
                py-3
            "
        >

            <option value="">All Types</option>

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

        <button
            class="
                rounded-2xl
                bg-gradient-to-r
                from-indigo-600
                to-cyan-500
                px-8
                text-white
                font-semibold
            "
        >

            Search

        </button>

    </div>

</form>