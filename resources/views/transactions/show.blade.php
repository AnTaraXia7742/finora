<x-app-layout>

    <x-slot name="header">

        <div class="flex items-center justify-between">

            <h2 class="text-2xl font-bold text-gray-800">

                Transaction Detail

            </h2>

            <a
                href="{{ route('transactions.index') }}"
                class="rounded-lg bg-gray-600 px-5 py-2 text-white hover:bg-gray-700">

                Back

            </a>

        </div>

    </x-slot>

    <div class="mx-auto max-w-4xl py-8">

        <div class="rounded-xl bg-white p-8 shadow">

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                <div>

                    <p class="text-sm text-gray-500">Title</p>

                    <p class="font-semibold">

                        {{ $transaction->title }}

                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Category</p>

                    <div class="flex items-center gap-2">

                        <div
                            class="h-4 w-4 rounded-full"
                            {!! 'style="background-color: '.$transaction->category->color.'"' !!}>
                        </div>

                        <span>

                            {{ $transaction->category->name }}

                        </span>

                    </div>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Type</p>

                    <p>

                        {{ ucfirst($transaction->type) }}

                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Amount</p>

                    <p class="font-bold text-lg">

                        Rp {{ number_format($transaction->amount,0,',','.') }}

                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Transaction Date</p>

                    <p>

                        {{ $transaction->transaction_date->format('d F Y') }}

                    </p>

                </div>

                <div>

                    <p class="text-sm text-gray-500">Created At</p>

                    <p>

                        {{ $transaction->created_at->format('d F Y H:i') }}

                    </p>

                </div>

            </div>

            <hr class="my-8">

            <div>

                <p class="text-sm text-gray-500">

                    Note

                </p>

                <p class="mt-2 whitespace-pre-line">

                    {{ $transaction->note ?: '-' }}

                </p>

            </div>

            <hr class="my-8">

            <div>

                <p class="mb-3 text-sm text-gray-500">

                    Attachment

                </p>

                @if($transaction->attachment)

                    @php

                        $extension = strtolower(pathinfo($transaction->attachment, PATHINFO_EXTENSION));

                    @endphp

                    @if(in_array($extension, ['jpg','jpeg','png','gif','webp']))

                        <img
                            src="{{ asset('storage/'.$transaction->attachment) }}"
                            class="max-h-96 rounded-lg border shadow">

                    @else

                        <a
                            href="{{ asset('storage/'.$transaction->attachment) }}"
                            target="_blank"
                            class="text-indigo-600 hover:underline">

                            Download Attachment

                        </a>

                    @endif

                @else

                    <p class="text-gray-500">

                        No attachment.

                    </p>

                @endif

            </div>

            <div class="mt-10 flex justify-end gap-3">

                <a
                    href="{{ route('transactions.edit',$transaction) }}"
                    class="rounded-lg bg-indigo-600 px-5 py-2 text-white hover:bg-indigo-700">

                    Edit

                </a>

            </div>

        </div>

    </div>

</x-app-layout>