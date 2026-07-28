@props([

    'padding' => 'p-6',

    'hover' => false,

])

<div

{{ $attributes->merge([

'class' =>

'rounded-3xl bg-white border border-slate-200 shadow-sm '.$padding.
($hover ? ' transition duration-300 hover:-translate-y-1 hover:shadow-xl' : '')

]) }}

>

{{ $slot }}

</div>