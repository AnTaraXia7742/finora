@props([

'title',

'value',

'color' => 'indigo',

'icon' => null,

])

<div
class="rounded-3xl
border
border-slate-200
bg-white
p-6
shadow-sm
transition
duration-300
hover:-translate-y-1
hover:shadow-xl">

    <div class="flex items-center justify-between">

        <div>

            <p class="text-sm text-slate-500">

                {{ $title }}

            </p>

            <h3 class="mt-3 text-3xl font-bold text-{{ $color }}-600">

                {{ $value }}

            </h3>

        </div>

        @if($icon)

            <div class="text-5xl">

                {{ $icon }}

            </div>

        @endif

    </div>

</div>