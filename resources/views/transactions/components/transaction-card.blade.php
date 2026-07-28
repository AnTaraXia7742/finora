<article
    x-data="{ active:false }"
    @mouseenter="active=true"
    @mouseleave="active=false"
    :class="active ? 'z-50' : 'z-0'"
    class="
        group
        relative
        rounded-3xl
        border
        border-slate-200
        bg-white/80
        backdrop-blur-xl
        shadow-sm
        transition-all
        duration-300
        hover:-translate-y-1
        hover:border-indigo-300
        hover:shadow-2xl
    ">

    {{-- Background Glow --}}
    <div
        class="
            absolute
            inset-0
            opacity-0
            transition
            duration-300
            group-hover:opacity-100
            bg-gradient-to-r
            from-indigo-500/5
            to-cyan-500/5
        ">
    </div>

    <div
        class="
            relative
            flex
            flex-col
            gap-6
            p-6
            lg:flex-row
            lg:items-center
            lg:justify-between
        ">

        {{-- LEFT --}}
        <div class="flex items-center gap-5">

            {{-- Icon --}}
            <div
                class="
                    flex
                    h-16
                    w-16
                    shrink-0
                    items-center
                    justify-center
                    rounded-2xl

                    @if($transaction->type=='income')
                        bg-green-100
                    @elseif($transaction->type=='expense')
                        bg-red-100
                    @else
                        bg-blue-100
                    @endif
                ">

                @if($transaction->type=='income')

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-8 w-8 text-green-600"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 12l5-5m0 0l5 5m-5-5v12"/>

                    </svg>

                @elseif($transaction->type=='expense')

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-8 w-8 text-red-600"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 12H5"/>

                    </svg>

                @else

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-8 w-8 text-blue-600"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 6v12m6-6H6"/>

                    </svg>

                @endif

            </div>

            {{-- Information --}}
            <div>

                <h3
                    class="
                        text-lg
                        font-bold
                        text-slate-800
                    ">

                    {{ $transaction->title }}

                </h3>

                <div
                    class="
                        mt-2
                        flex
                        flex-wrap
                        items-center
                        gap-2
                    ">

                    <span
                        class="
                            rounded-full
                            bg-slate-100
                            px-3
                            py-1
                            text-xs
                            font-semibold
                            text-slate-600
                        ">

                        {{ $transaction->category->name }}

                    </span>

                    <span
                        class="
                            rounded-full
                            px-3
                            py-1
                            text-xs
                            font-bold

                            @if($transaction->type=='income')
                                bg-green-100 text-green-700
                            @elseif($transaction->type=='expense')
                                bg-red-100 text-red-700
                            @else
                                bg-blue-100 text-blue-700
                            @endif
                        ">

                        {{ ucfirst($transaction->type) }}

                    </span>

                </div>

                <p
                    class="
                        mt-3
                        text-sm
                        text-slate-500
                    ">

                    {{ $transaction->transaction_date->format('d M Y') }}

                </p>

            </div>

        </div>

{{-- RIGHT --}}
<div
    class="
        flex
        flex-col
        items-end
        gap-4
    "
>

    <h2
        class="
            text-2xl
            font-black

            @if($transaction->type=='income')
                text-green-600
            @elseif($transaction->type=='expense')
                text-red-600
            @else
                text-blue-600
            @endif
        "
    >
        Rp {{ number_format($transaction->amount,0,',','.') }}
    </h2>

{{-- Action --}}
<div
    class="
        flex
        items-center
        gap-2

        opacity-0
        translate-y-2

        transition-all
        duration-300

        group-hover:opacity-100
        group-hover:translate-y-0
    "
>

    {{-- View --}}
    <a
        href="{{ route('transactions.show',$transaction) }}"
        title="View Detail"
        class="
            flex
            h-10
            w-10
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
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.8"
            stroke="currentColor"
            class="h-5 w-5"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M2.25 12S5.25 5.25 12 5.25 21.75 12 21.75 12 18.75 18.75 12 18.75 2.25 12 2.25 12Z"
            />
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M12 15.75A3.75 3.75 0 1 0 12 8.25a3.75 3.75 0 0 0 0 7.5Z"
            />
        </svg>

    </a>

    {{-- Edit --}}
    <a
        href="{{ route('transactions.edit',$transaction) }}"
        title="Edit Transaction"
        class="
            flex
            h-10
            w-10
            items-center
            justify-center
            rounded-xl
            bg-slate-100
            text-slate-600
            transition-all
            duration-300
            hover:bg-amber-500
            hover:text-white
        "
    >

        <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.8"
            stroke="currentColor"
            class="h-5 w-5"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M16.862 3.487a2.25 2.25 0 1 1 3.182 3.182L8.25 18.463 3.75 19.5l1.037-4.5L16.862 3.487Z"
            />
        </svg>

    </a>

    {{-- Delete --}}
    <form
        action="{{ route('transactions.destroy',$transaction) }}"
        method="POST"
        onsubmit="return confirm('Delete this transaction?')"
    >

        @csrf
        @method('DELETE')

        <button
            type="submit"
            title="Delete Transaction"
            class="
                flex
                h-10
                w-10
                items-center
                justify-center
                rounded-xl
                bg-slate-100
                text-slate-600
                transition-all
                duration-300
                hover:bg-red-600
                hover:text-white
            "
        >

            <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.8"
                stroke="currentColor"
                class="h-5 w-5"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6 7.5h12m-9.75 0V6A1.5 1.5 0 0 1 9.75 4.5h4.5A1.5 1.5 0 0 1 15.75 6v1.5M9 10.5v6m6-6v6M7.5 7.5l.75 12A1.5 1.5 0 0 0 9.747 21h4.506a1.5 1.5 0 0 0 1.497-1.5l.75-12"
                />
            </svg>

        </button>

    </form>

</div>

</div>



        </div>

    </div>

</article>