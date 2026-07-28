<nav
    class="
        fixed
        bottom-5
        left-1/2
        z-50
        flex
        w-[92%]
        max-w-md
        -translate-x-1/2
        items-center
        justify-between
        rounded-full
        border
        border-white/10
        bg-slate-900/80
        px-5
        py-3
        shadow-2xl
        backdrop-blur-xl
        lg:hidden
    "
>

    {{-- Dashboard --}}
    <a
        href="{{ route('dashboard') }}"
        class="
            flex
            flex-col
            items-center
            transition
            duration-300
            {{ request()->routeIs('dashboard')
                ? 'text-indigo-400 scale-110'
                : 'text-slate-400 hover:text-white'
            }}
        "
    >
        <span class="text-xl">🏠</span>
    </a>

    {{-- Transactions --}}
    <a
        href="{{ route('transactions.index') }}"
        class="
            flex
            flex-col
            items-center
            transition
            duration-300
            {{ request()->routeIs('transactions.*')
                ? 'text-indigo-400 scale-110'
                : 'text-slate-400 hover:text-white'
            }}
        "
    >
        <span class="text-xl">💳</span>
    </a>

    {{-- Add Transaction --}}
    <a
        href="{{ route('transactions.create') }}"
        class="
            -mt-10
            flex
            h-16
            w-16
            items-center
            justify-center
            rounded-full
            bg-gradient-to-r
            from-indigo-600
            to-cyan-500
            text-3xl
            font-bold
            text-white
            shadow-xl
            transition
            duration-300
            hover:scale-110
        "
    >
        +
    </a>

    {{-- Categories --}}
    <a
        href="{{ route('categories.index') }}"
        class="
            flex
            flex-col
            items-center
            transition
            duration-300
            {{ request()->routeIs('categories.*')
                ? 'text-indigo-400 scale-110'
                : 'text-slate-400 hover:text-white'
            }}
        "
    >
        <span class="text-xl">📁</span>
    </a>

    {{-- Reports --}}
    <a
        href="{{ route('reports.index') }}"
        class="
            flex
            flex-col
            items-center
            transition
            duration-300
            {{ request()->routeIs('reports.*')
                ? 'text-indigo-400 scale-110'
                : 'text-slate-400 hover:text-white'
            }}
        "
    >
        <span class="text-xl">📈</span>
    </a>

</nav>