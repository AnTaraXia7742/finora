<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <h2 class="text-2xl font-bold text-gray-800">
                Edit Transaction
            </h2>

            <a
                href="{{ route('transactions.index') }}"
                class="rounded-lg bg-gray-600 px-5 py-2 text-white hover:bg-gray-700">

                ← Back

            </a>

        </div>

    </x-slot>

    <div class="max-w-4xl mx-auto py-8">

        <div class="rounded-xl bg-white shadow">

            <form
                action="{{ route('transactions.update', $transaction) }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6 p-8">

                @csrf
                @method('PUT')

                {{-- Title --}}
                <div>

                    <label class="mb-2 block font-semibold">
                        Title
                    </label>

                    <input
                        type="text"
                        name="title"
                        value="{{ old('title', $transaction->title) }}"
                        class="w-full rounded-lg border-gray-300">

                    @error('title')
                        <p class="mt-1 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                {{-- Category --}}
                <div>

                    <label class="mb-2 block font-semibold">
                        Category
                    </label>

                    <select
                        name="category_id"
                        class="w-full rounded-lg border-gray-300">

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                @selected(old('category_id', $transaction->category_id) == $category->id)>

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Amount --}}
                <div>

                    <label class="mb-2 block font-semibold">
                        Amount
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="amount"
                        value="{{ old('amount', $transaction->amount) }}"
                        class="w-full rounded-lg border-gray-300">

                </div>

                {{-- Date --}}
                <div>

                    <label class="mb-2 block font-semibold">
                        Transaction Date
                    </label>

                    <input
                        type="date"
                        name="transaction_date"
                        value="{{ old('transaction_date', $transaction->transaction_date->format('Y-m-d')) }}"
                        class="w-full rounded-lg border-gray-300">

                </div>

                {{-- Note --}}
                <div>

                    <label class="mb-2 block font-semibold">
                        Note
                    </label>

                    <textarea
                        name="note"
                        rows="4"
                        class="w-full rounded-lg border-gray-300">{{ old('note', $transaction->note) }}</textarea>

                </div>

                {{-- Attachment Lama --}}
                @if($transaction->attachment)

                    <div>

                        <label class="mb-2 block font-semibold">
                            Current Attachment
                        </label>

                        <a
                            href="{{ asset('storage/'.$transaction->attachment) }}"
                            target="_blank"
                            class="text-indigo-600 hover:underline">

                            View Current Attachment

                        </a>

                    </div>

                @endif

                {{-- Upload Baru --}}
                <div>

                    <label class="mb-2 block font-semibold">
                        Replace Attachment
                    </label>

                    <input
                        type="file"
                        name="attachment"
                        class="block w-full">

                </div>

                {{-- Button --}}
                <div class="flex justify-end gap-3">

                    <a
                        href="{{ route('transactions.index') }}"
                        class="rounded-lg bg-gray-500 px-5 py-2 text-white hover:bg-gray-600">

                        Cancel

                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-indigo-600 px-5 py-2 text-white hover:bg-indigo-700">

                        Save Changes

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>