<header
    class="fixed inset-x-0 top-0 z-40 border-b border-slate-200/70 bg-white/90 backdrop-blur-xl lg:hidden"
>
    <div class="mx-auto flex h-16 max-w-md items-center justify-between px-5">

        {{-- Logo --}}
        <a
            href="{{ route('dashboard') }}"
            class="flex items-center gap-3"
        >
            <div
                class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-r from-indigo-600 to-cyan-500 font-black text-white shadow-lg"
            >
                F
            </div>

            <div>
                <h2 class="text-lg font-bold text-slate-800">
                    Finora
                </h2>

                <p class="text-xs text-slate-500">
                    Smart Finance
                </p>
            </div>
        </a>

        {{-- Right Menu --}}
        <div class="flex items-center gap-2">

            <x-mobile.notification-button />

            <x-theme.toggle />

            <x-mobile.profile-dropdown />

        </div>

    </div>
</header>