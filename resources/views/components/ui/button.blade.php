@props([
    'variant' => 'primary',
])

@php

$classes = [

'primary' =>

'bg-indigo-600 hover:bg-indigo-700 text-white',

'success' =>

'bg-emerald-600 hover:bg-emerald-700 text-white',

'danger' =>

'bg-red-600 hover:bg-red-700 text-white',

'warning' =>

'bg-amber-500 hover:bg-amber-600 text-white',

'secondary' =>

'bg-slate-200 hover:bg-slate-300 text-slate-700',

];

@endphp

<button

{{ $attributes->merge([

'class'=>

'inline-flex items-center justify-center rounded-xl px-5 py-3 font-semibold transition duration-200 shadow-sm '.$classes[$variant]

]) }}

>

{{ $slot }}

</button>