@props([

'title',

'subtitle' => null,

])

<div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-center">

    <div>

        <h1 class="text-4xl font-bold tracking-tight text-slate-800">

            {{ $title }}

        </h1>

        @if($subtitle)

            <p class="mt-2 text-slate-500">

                {{ $subtitle }}

            </p>

        @endif

    </div>

    {{ $actions ?? '' }}

</div>