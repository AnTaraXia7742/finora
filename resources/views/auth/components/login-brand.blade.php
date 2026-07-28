<div
    class="
        hidden
        lg:flex
        flex-col
        justify-center
        relative
        overflow-hidden
        rounded-[40px]
        bg-gradient-to-br
        from-[#111827]
        via-[#1e1b4b]
        to-[#0f172a]
        p-14
        text-white
    "
>

    {{-- Glow Background --}}
    <div
        class="
            absolute
            -top-32
            -left-32
            h-80
            w-80
            rounded-full
            bg-indigo-500/30
            blur-[120px]
        "
    ></div>

    <div
        class="
            absolute
            bottom-0
            right-0
            h-80
            w-80
            rounded-full
            bg-cyan-500/20
            blur-[120px]
        "
    ></div>

    <div class="relative z-10">

        {{-- Logo --}}
        <div class="flex items-center gap-4">

            <div
                class="
                    flex
                    h-20
                    w-20
                    items-center
                    justify-center
                    rounded-3xl
                    bg-gradient-to-r
                    from-indigo-500
                    to-cyan-500
                    text-4xl
                    font-black
                    shadow-2xl
                "
            >
                F
            </div>

            <div>

                <h1
                    class="
                        text-5xl
                        font-black
                        tracking-wide
                    "
                >
                    Finora
                </h1>

                <p
                    class="
                        mt-2
                        text-lg
                        text-slate-300
                    "
                >
                    Smart Personal Finance
                </p>

            </div>

        </div>

        {{-- Heading --}}
        <div class="mt-16">

            <h2
                class="
                    text-6xl
                    font-black
                    leading-tight
                "
            >
                Smart Finance,

                <br>

                Better Future.
            </h2>

            <p
                class="
                    mt-8
                    max-w-xl
                    text-xl
                    leading-9
                    text-slate-300
                "
            >
                Manage income, expenses, savings and investments
                in one beautiful dashboard.

                Track your financial growth effortlessly.

            </p>

        </div>

        {{-- Mini Dashboard --}}
        <div
            class="
                mt-16
                rounded-3xl
                border
                border-white/10
                bg-white/5
                p-8
                backdrop-blur-xl
            "
        >

            <p class="text-slate-300">

                Total Balance

            </p>

            <h3
                class="
                    mt-2
                    text-4xl
                    font-black
                "
            >
                Rp 24.850.000
            </h3>

            <div class="mt-8 grid grid-cols-3 gap-4">

                <div
                    class="
                        rounded-2xl
                        bg-emerald-500/20
                        p-4
                    "
                >

                    <p class="text-sm text-slate-300">

                        Income

                    </p>

                    <p
                        class="
                            mt-2
                            font-bold
                            text-emerald-300
                        "
                    >
                        Rp18.9M
                    </p>

                </div>

                <div
                    class="
                        rounded-2xl
                        bg-red-500/20
                        p-4
                    "
                >

                    <p class="text-sm text-slate-300">

                        Expense

                    </p>

                    <p
                        class="
                            mt-2
                            font-bold
                            text-red-300
                        "
                    >
                        Rp6.4M
                    </p>

                </div>

                <div
                    class="
                        rounded-2xl
                        bg-cyan-500/20
                        p-4
                    "
                >

                    <p class="text-sm text-slate-300">

                        Saving

                    </p>

                    <p
                        class="
                            mt-2
                            font-bold
                            text-cyan-300
                        "
                    >
                        68%
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>