<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>Finora</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        [x-cloak]{
            display:none !important;
        }

    </style>

</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    @include('layouts.mobile-topbar')

<div class="min-h-screen lg:flex">

    {{-- Sidebar --}}
    @include('layouts.partials.sidebar')

    {{-- Content --}}
    <div
        class="
            flex
            min-w-0
            flex-1
            flex-col
            lg:ml-72
        "
    >

        @include('layouts.partials.navbar')

<main class="pt-16 lg:pt-0">

            <div class="w-full max-w-none">

                {{ $slot }}

            </div>

        </main>

    </div>

</div>

{{-- Global Components --}}
<x-ui.toast />

<x-ui.confirm-modal />

<x-loading.bubu-loader />

{{-- Scripts --}}
@stack('scripts')

@include('layouts.mobile-navbar')
</body>

</html>