<div
    class="
        rounded-3xl
        border
        border-slate-200
        bg-white
        p-6
        shadow-sm
    "
>

    <h3 class="text-2xl font-bold text-slate-800">

        🤖 AI Financial Insight

    </h3>

    <p class="mt-2 text-sm text-slate-500">

        Personalized insights generated from your financial activities.

    </p>

    <div class="mt-6 space-y-3">

        @forelse($recommendation as $item)

            <div
                class="
                    flex
                    items-start
                    gap-3
                    rounded-xl
                    bg-slate-50
                    p-3
                "
            >

                <div
                    class="
                        mt-0.5
                        flex
                        h-6
                        w-6
                        items-center
                        justify-center
                        rounded-full
                        bg-green-100
                        text-green-600
                        text-xs
                        font-bold
                    "
                >
                    ✓
                </div>

                <p
                    class="
                        text-sm
                        text-slate-700
                    "
                >
                    {{ $item }}
                </p>

            </div>

        @empty

            <div
                class="
                    rounded-xl
                    bg-slate-50
                    p-4
                    text-sm
                    text-slate-500
                "
            >

                No financial insights available yet.

            </div>

        @endforelse

    </div>

</div>