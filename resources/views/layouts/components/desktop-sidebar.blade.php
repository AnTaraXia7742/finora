<aside
class="
hidden
lg:flex

fixed
left-0
top-0

z-50

h-screen
w-72

flex-col

bg-slate-950

border-r
border-slate-800
">

    {{-- Logo --}}
    <div class="px-8 py-8">

        <h1 class="text-4xl font-extrabold tracking-tight text-white">

            Fin<span class="text-indigo-500">ora</span>

        </h1>

        <p class="mt-2 text-sm text-slate-400">

            Smart Personal Finance

        </p>

    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-2 px-4">

        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 rounded-2xl px-5 py-3
           {{ request()->routeIs('dashboard')
                ? 'bg-indigo-600 text-white shadow-lg'
                : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}
           transition-all duration-200">

            📊

            Dashboard

        </a>

        <a href="{{ route('transactions.index') }}"
           class="flex items-center gap-3 rounded-2xl px-5 py-3
           {{ request()->routeIs('transactions.*')
                ? 'bg-indigo-600 text-white shadow-lg'
                : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}
           transition-all duration-200">

            💳

            Transactions

        </a>

        <a href="{{ route('categories.index') }}"
           class="flex items-center gap-3 rounded-2xl px-5 py-3
           {{ request()->routeIs('categories.*')
                ? 'bg-indigo-600 text-white shadow-lg'
                : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}
           transition-all duration-200">

            🗂

            Categories

        </a>

        <a href="{{ route('reports.index') }}"
           class="flex items-center gap-3 rounded-2xl px-5 py-3
           {{ request()->routeIs('reports.*')
                ? 'bg-indigo-600 text-white shadow-lg'
                : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}
           transition-all duration-200">

            📈

            Reports

        </a>

    </nav>

    {{-- Bottom --}}
    <div class="border-t border-slate-800 p-5">

        <div class="mb-5">

            <p class="font-semibold text-white">

                {{ Auth::user()->name }}

            </p>

            <p class="text-sm text-slate-400">

                {{ Auth::user()->email }}

            </p>

        </div>

        <a href="{{ route('profile.edit') }}"
           class="mb-3 flex items-center gap-3 rounded-xl px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white transition">

            ⚙️

            Profile

        </a>

        <form
            method="POST"
            action="{{ route('logout') }}">

            @csrf

            <button
                class="flex w-full items-center gap-3 rounded-xl px-4 py-3
                text-red-300 hover:bg-red-500 hover:text-white transition">

                🚪

                Logout

            </button>

        </form>

    </div>

</aside>