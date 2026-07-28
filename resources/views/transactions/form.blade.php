<form
    action="{{ route('transactions.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="
        rounded-3xl
        border
        border-slate-200
        bg-white/80
        backdrop-blur-xl
        p-8
        shadow-sm
    ">

    @csrf

    <div class="grid gap-8">

        {{-- Title --}}
        <div>

            <label
                for="title"
                class="
                    mb-2
                    block
                    text-sm
                    font-semibold
                    text-slate-700
                ">

                Transaction Title

            </label>

            <input
                id="title"
                type="text"
                name="title"
                value="{{ old('title') }}"
                placeholder="Example: Monthly Salary"
                class="
                    w-full
                    rounded-2xl
                    border
                    border-slate-200
                    bg-white
                    px-5
                    py-4
                    transition
                    focus:border-indigo-500
                    focus:ring-2
                    focus:ring-indigo-200
                ">

            @error('title')

                <p class="mt-2 text-sm text-red-500">

                    {{ $message }}

                </p>

            @enderror

        </div>

        {{-- Amount --}}
        <div>

            <label
                for="amount"
                class="
                    mb-2
                    block
                    text-sm
                    font-semibold
                    text-slate-700
                ">

                Amount

            </label>

            <input
                id="amount"
                type="number"
                name="amount"
                value="{{ old('amount') }}"
                placeholder="0"
                class="
                    w-full
                    rounded-2xl
                    border
                    border-slate-200
                    bg-white
                    px-5
                    py-4
                    transition
                    focus:border-indigo-500
                    focus:ring-2
                    focus:ring-indigo-200
                ">

            @error('amount')

                <p class="mt-2 text-sm text-red-500">

                    {{ $message }}

                </p>

            @enderror

        </div>

        <div class="grid gap-6 md:grid-cols-2">

            {{-- Type --}}
            <div>

                <label
                    class="
                        mb-2
                        block
                        text-sm
                        font-semibold
                        text-slate-700
                    ">

                    Transaction Type

                </label>

                <select
                    id="type"
                    name="type"
                    class="
                        w-full
                        rounded-2xl
                        border
                        border-slate-200
                        bg-white
                        px-5
                        py-4
                        transition
                        focus:border-indigo-500
                        focus:ring-2
                        focus:ring-indigo-200
                    ">

                    <option value="income">Income</option>

                    <option value="expense">Expense</option>

                    <option value="saving">Saving</option>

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
                        text-slate-700
                    ">

                    Category

                </label>

                <select
                    name="category_id"
                    class="
                        w-full
                        rounded-2xl
                        border
                        border-slate-200
                        bg-white
                        px-5
                        py-4
                        transition
                        focus:border-indigo-500
                        focus:ring-2
                        focus:ring-indigo-200
                    ">

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            @selected(old('category_id')==$category->id)>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

        </div>

        {{-- Date --}}
        <div>

            <label
                class="
                    mb-2
                    block
                    text-sm
                    font-semibold
                    text-slate-700
                ">

                Transaction Date

            </label>

            <input
                type="date"
                name="transaction_date"
                value="{{ old('transaction_date', now()->format('Y-m-d')) }}"
                class="
                    w-full
                    rounded-2xl
                    border
                    border-slate-200
                    bg-white
                    px-5
                    py-4
                    transition
                    focus:border-indigo-500
                    focus:ring-2
                    focus:ring-indigo-200
                ">

        </div>

        {{-- Description --}}
        <div>

            <label
                class="
                    mb-2
                    block
                    text-sm
                    font-semibold
                    text-slate-700
                ">

                Description

            </label>

            <textarea
                name="description"
                rows="5"
                placeholder="Optional description..."
                class="
                    w-full
                    rounded-2xl
                    border
                    border-slate-200
                    bg-white
                    px-5
                    py-4
                    transition
                    focus:border-indigo-500
                    focus:ring-2
                    focus:ring-indigo-200
                ">{{ old('description') }}</textarea>

        </div>

        {{-- Footer --}}
        <div
            class="
                flex
                flex-wrap
                gap-4
                pt-4
            ">

            <button
                type="submit"
                class="
                    rounded-2xl
                    bg-gradient-to-r
                    from-indigo-600
                    to-cyan-500
                    px-8
                    py-4
                    font-bold
                    text-white
                    transition
                    hover:scale-105
                ">

                Save Transaction

            </button>

            <a
                href="{{ route('transactions.index') }}"
                class="
                    rounded-2xl
                    border
                    border-slate-200
                    bg-white
                    px-8
                    py-4
                    font-semibold
                    text-slate-700
                    transition
                    hover:bg-slate-100
                ">

                Cancel

            </a>

        </div>

    </div>

</form>