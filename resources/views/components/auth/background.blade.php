<div class="absolute inset-0 overflow-hidden">

    {{-- Base Background --}}
    <div
        class="absolute inset-0 bg-gradient-to-br from-slate-950 via-indigo-950 to-slate-950">
    </div>

    {{-- Glow Top Left --}}
    <div
        class="absolute -left-32 -top-24 h-96 w-96 rounded-full bg-cyan-500/20 blur-3xl">
    </div>

    {{-- Glow Bottom Right --}}
    <div
        class="absolute -bottom-32 -right-32 h-[30rem] w-[30rem] rounded-full bg-indigo-600/20 blur-3xl">
    </div>

    {{-- Glow Center --}}
    <div
        class="absolute left-1/2 top-1/2 h-80 w-80 -translate-x-1/2 -translate-y-1/2 rounded-full bg-sky-400/10 blur-[120px]">
    </div>

    {{-- Grid --}}
    <div
        class="absolute inset-0 opacity-[0.04]"
        style="
            background-image:
            linear-gradient(to right,#ffffff 1px,transparent 1px),
            linear-gradient(to bottom,#ffffff 1px,transparent 1px);
            background-size:48px 48px;
        ">
    </div>

</div>