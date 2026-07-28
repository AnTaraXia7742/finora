<x-layouts.auth>

    <x-auth.auth-card>

        <div class="mb-8">

            <h1
                class="
                    text-4xl
                    font-black
                    tracking-tight
                    text-white
                "
            >
                Welcome Back
            </h1>

            <p
                class="
                    mt-3
                    text-slate-400
                "
            >
                Sign in to continue using Finora.
            </p>

        </div>

        <x-auth-session-status
            class="mb-6"
            :status="session('status')"
        />

        <form
            method="POST"
            action="{{ route('login') }}"
            class="space-y-6"
        >

            @csrf

            {{-- Email --}}
            <div>

                <label
                    for="email"
                    class="
                        mb-2
                        block
                        text-sm
                        font-semibold
                        text-slate-300
                    "
                >
                    Email Address
                </label>

                <div
                    class="
                        flex
                        items-center
                        rounded-2xl
                        border
                        border-white/10
                        bg-white/5
                        px-5
                    "
                >

                    <span
                        class="
                            mr-3
                            text-lg
                        "
                    >
                        📧
                    </span>

                    <x-text-input
                        id="email"
                        name="email"
                        type="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                        class="
                            h-14
                            w-full
                            border-0
                            bg-transparent
                            text-white
                            placeholder:text-slate-500
                            focus:ring-0
                        "
                    />

                </div>

                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2"
                />

            </div>

            {{-- Password --}}
            <div>

                <div
                    class="
                        mb-2
                        flex
                        items-center
                        justify-between
                    "
                >

                    <label
                        for="password"
                        class="
                            text-sm
                            font-semibold
                            text-slate-300
                        "
                    >
                        Password
                    </label>

                    @if(Route::has('password.request'))

                        <a
                            href="{{ route('password.request') }}"
                            class="
                                text-sm
                                text-cyan-400
                                transition
                                hover:text-cyan-300
                            "
                        >
                            Forgot Password?
                        </a>

                    @endif

                </div>

                <div
                    class="
                        flex
                        items-center
                        rounded-2xl
                        border
                        border-white/10
                        bg-white/5
                        px-5
                    "
                >

                    <span
                        class="
                            mr-3
                            text-lg
                        "
                    >
                        🔒
                    </span>

                    <x-text-input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="
                            h-14
                            w-full
                            border-0
                            bg-transparent
                            text-white
                            focus:ring-0
                        "
                    />

                </div>

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2"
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
                        gap-3
                        text-sm
                        text-slate-300
                    "
                >

                    <input
                        type="checkbox"
                        name="remember"
                        class="
                            rounded
                            border-slate-600
                            bg-slate-900
                            text-cyan-500
                        "
                    >

                    Remember me

                </label>

            </div>

            {{-- Login Button --}}
            <button
                type="submit"
                class="
                    w-full
                    rounded-2xl
                    bg-gradient-to-r
                    from-cyan-500
                    via-blue-500
                    to-indigo-600
                    py-4
                    text-lg
                    font-bold
                    text-white
                    transition
                    duration-300
                    hover:-translate-y-1
                    hover:shadow-xl
                    hover:shadow-cyan-500/30
                "
            >
                Sign In
            </button>

            {{-- Register --}}
            <div
                class="
                    pt-2
                    text-center
                    text-sm
                    text-slate-400
                "
            >

                Don't have an account?

                <a
                    href="{{ route('register') }}"
                    class="
                        font-semibold
                        text-cyan-400
                        transition
                        hover:text-cyan-300
                    "
                >
                    Create one
                </a>

            </div>

        </form>

        <x-auth.auth-footer />

    </x-auth.auth-card>

</x-layouts.auth>