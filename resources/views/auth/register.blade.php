<x-layouts.auth>

    <x-auth.auth-card>

        <div class="mb-8">

            <h1 class="text-3xl font-black text-white">

                Create Account

            </h1>

            <p class="mt-2 text-slate-400">

                Join Finora and start managing your finances smarter.

            </p>

        </div>

        <form
            method="POST"
            action="{{ route('register') }}"
            class="space-y-6"
        >

            @csrf

            {{-- Name --}}
            <div>

                <x-input-label
                    for="name"
                    value="Full Name"
                />

                <x-text-input
                    id="name"
                    class="mt-2 block w-full"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                />

                <x-input-error
                    :messages="$errors->get('name')"
                    class="mt-2"
                />

            </div>

            {{-- Email --}}
            <div>

                <x-input-label
                    for="email"
                    value="Email Address"
                />

                <x-text-input
                    id="email"
                    class="mt-2 block w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                />

                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2"
                />

            </div>

            {{-- Password --}}
            <div>

                <x-input-label
                    for="password"
                    value="Password"
                />

                <x-text-input
                    id="password"
                    class="mt-2 block w-full"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                />

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2"
                />

            </div>

            {{-- Confirm Password --}}
            <div>

                <x-input-label
                    for="password_confirmation"
                    value="Confirm Password"
                />

                <x-text-input
                    id="password_confirmation"
                    class="mt-2 block w-full"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                />

                <x-input-error
                    :messages="$errors->get('password_confirmation')"
                    class="mt-2"
                />

            </div>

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
                    hover:scale-[1.02]
                    hover:shadow-xl
                    hover:shadow-cyan-500/30
                "
            >

                Create Account

            </button>

        </form>

        <div
            class="
                mt-8
                border-t
                border-white/10
                pt-6
                text-center
            "
        >

            <span class="text-slate-400">

                Already have an account?

            </span>

            <a
                href="{{ route('login') }}"
                class="
                    ml-2
                    font-semibold
                    text-cyan-400
                    hover:text-cyan-300
                "
            >

                Sign In

            </a>

        </div>

    </x-auth.auth-card>

</x-layouts.auth>