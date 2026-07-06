<nav class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-8">

    <div>

        <input
            type="text"
            placeholder="Search..."
            class="w-80 rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

    </div>

    <div class="flex items-center gap-5">

        <button class="text-slate-500">

            🔔

        </button>

        <div class="text-right">

            <p class="font-semibold">

                {{ Auth::user()->name }}

            </p>

            <small class="text-slate-500">

                {{ Auth::user()->email }}

            </small>

        </div>

    </div>

</nav>