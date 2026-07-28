<div class="mb-6 flex items-center justify-between">

    <div>

        <h2 class="text-2xl font-bold text-slate-800">

            {{ $title }}

        </h2>

        @isset($subtitle)

            <p class="mt-1 text-sm text-slate-500">

                {{ $subtitle }}

            </p>

        @endisset

    </div>

    @isset($action)

        {{ $action }}

    @endisset

</div>