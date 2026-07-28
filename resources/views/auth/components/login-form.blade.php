<div
    class="
        rounded-[40px]
        border
        border-white/10
        bg-white/70
        p-10
        shadow-2xl
        backdrop-blur-2xl
        dark:bg-slate-900/70
    "
>

    <div class="text-center">

        <div
            class="
                mx-auto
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
                text-white
                shadow-xl
            "
        >
            F
        </div>

        <h2
            class="
                mt-6
                text-4xl
                font-black
                text-slate-800
                dark:text-white
            "
        >
            Welcome Back 👋
        </h2>

        <p
            class="
                mt-2
                text-slate-500
            "
        >
            Sign in to continue using Finora
        </p>

    </div>

    <form
        method="POST"
        action="{{ route('login') }}"
        class="mt-10 space-y-6"
    >

        @csrf

        {{-- Session --}}
        <x-auth-session-status
            class="mb-4"
            :status="session('status')"
        />

        {{-- Email --}}
        <div>

            <x-input-label
                for="email"
                :value="'Email Address'"
            />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-2 block w-full rounded-2xl"
                :value="old('email')"
                required
                autofocus
            />

            <x-input-error
                class="mt-2"
                :messages="$errors->get('email')"
            />

        </div>

        {{-- Password --}}
        <div>

            <x-input-label
                for="password"
                :value="'Password'"
            />

            <x-text-input
                id="password"
                type="password"
                name="password"
                class="mt-2 block w-full rounded-2xl"
                required
            />

            <x-input-error
                class="mt-2"
                :messages="$errors->get('password')"
            />

        </div>

        {{-- Remember --}}
        <div
            class="
                flex
                items-center
                justify-between
            "
        >

            <label
                class="
                    flex
                    items-center
                    gap-2
                "
            >

                <input
                    type="checkbox"
                    name="remember"
                    class="
                        rounded
                        border-slate-300
                        text-indigo-600
                    "
                >

                <span
                    class="
                        text-sm
                        text-slate-600
                    "
                >
                    Remember me
                </span>

            </label>

            @if (Route::has('password.request'))

                <a
                    href="{{ route('password.request') }}"
                    class="
                        text-sm
                        font-medium
                        text-indigo-600
                        hover:text-indigo-800
                    "
                >
                    Forgot Password?
                </a>

            @endif

        </div>

        {{-- Login Button --}}
        <button
            type="submit"
            class="
                w-full
                rounded-2xl
                bg-gradient-to-r
                from-indigo-600
                to-cyan-500
                py-4
                text-lg
                font-bold
                text-white
                shadow-xl
                transition
                duration-300
                hover:scale-[1.02]
                hover:shadow-indigo-500/40
            "
        >
            Log In →
        </button>

        {{-- Divider --}}
        <div
            class="
                flex
                items-center
                gap-4
            "
        >

            <div class="h-px flex-1 bg-slate-300"></div>

            <span
                class="
                    text-sm
                    text-slate-400
                "
            >
                OR
            </span>

            <div class="h-px flex-1 bg-slate-300"></div>

        </div>

        {{-- Register --}}
        <div class="text-center">

            <p class="text-slate-500">

                Don't have an account?

            </p>

            <a
                href="{{ route('register') }}"
                class="
                    mt-4
                    inline-flex
                    items-center
                    justify-center
                    rounded-2xl
                    border
                    border-indigo-500
                    px-8
                    py-3
                    font-bold
                    text-indigo-600
                    transition
                    hover:bg-indigo-600
                    hover:text-white
                "
            >
                Create Account
            </a>

        </div>

    </form>

</div>