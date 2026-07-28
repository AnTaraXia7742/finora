<div
    x-data="{ open: false }"
    class="relative"
>

    {{-- Avatar --}}
    <button
        type="button"
        @click="open = !open"
        class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-white shadow transition hover:shadow-lg"
    >

        <img
            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=4F46E5&color=ffffff"
            alt="{{ Auth::user()->name }}"
            class="h-full w-full object-cover"
        >

    </button>

    {{-- Dropdown --}}
    <div
        x-cloak
        x-show="open"
        @click.outside="open = false"

        x-transition

        class="absolute right-0 mt-3 w-72 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl"
    >

        {{-- Header --}}
        <div
            class="bg-gradient-to-r from-indigo-600 to-cyan-500 p-5 text-white"
        >

            <div class="flex items-center gap-4">

                <img
                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=ffffff&color=4F46E5"
                    class="h-14 w-14 rounded-2xl border-2 border-white"
                >

                <div>

                    <h3 class="font-bold">

                        {{ Auth::user()->name }}

                    </h3>

                    <p class="text-sm text-white/80">

                        {{ Auth::user()->email }}

                    </p>

                </div>

            </div>

        </div>

        {{-- Menu --}}
        <a
            href="{{ route('profile.edit') }}"
            class="block px-5 py-4 hover:bg-slate-100"
        >
            👤 My Profile
        </a>

        <a
            href="{{ route('profile.edit') }}"
            class="block px-5 py-4 hover:bg-slate-100"
        >
            ⚙️ Account Settings
        </a>

        <form
            action="{{ route('logout') }}"
            method="POST"
        >

            @csrf

            <button
                type="submit"
                class="block w-full border-t px-5 py-4 text-left text-red-600 hover:bg-red-50"
            >

                🚪 Logout

            </button>

        </form>

    </div>

</div>