<nav
class="
hidden
lg:flex

sticky
top-0
z-40

items-center
justify-between

border-b
border-slate-200

bg-white/95

backdrop-blur-xl

px-6
lg:px-10

shadow-sm

w-full
">

    {{-- Left Side --}}
    <div>

        <h2 class="text-lg lg:text-xl font-bold text-slate-800">

            @if(now()->hour < 12)

                ☀️ Good Morning,

            @elseif(now()->hour < 18)

                🌤 Good Afternoon,

            @else

                🌙 Good Evening,

            @endif

            {{ Auth::user()->name }}

        </h2>

        <p class="mt-1 text-sm text-slate-500">

            {{ now()->format('l, d F Y') }}

        </p>

    </div>

    {{-- Right Side --}}
    <div class="flex items-center gap-3 lg:gap-5">

        {{-- Search --}}
        <div class="hidden lg:block">

            <input
                type="text"
                placeholder="Search..."
                class="w-56 xl:w-72 rounded-2xl border border-slate-200
                bg-slate-50
                px-5 py-3
                text-sm
                focus:border-indigo-500
                focus:ring-indigo-500">

        </div>

        {{-- Notification --}}
        <button
            class="relative rounded-2xl bg-white p-3 shadow transition hover:-translate-y-0.5 hover:shadow-lg">

            🔔

            <span
                class="absolute right-2 top-2 h-2 w-2 rounded-full bg-red-500">

            </span>

        </button>
<x-theme.toggle />
        {{-- Avatar --}}
        <div
            class="flex items-center gap-4 rounded-2xl bg-white px-4 py-2 shadow">

            <div
                class="flex h-12 w-12 items-center justify-center rounded-full bg-indigo-600 text-lg font-bold text-white">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>

            <div class="hidden text-left lg:block">

                <p class="font-semibold text-slate-800">

                    {{ Auth::user()->name }}

                </p>

                <small class="text-slate-500">

                    {{ Auth::user()->email }}

                </small>

            </div>

        </div>

    </div>

</nav>