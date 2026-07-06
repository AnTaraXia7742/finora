<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Finora</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-slate-100">

<div class="flex">

    @include('layouts.partials.sidebar')

    <div class="flex-1 min-h-screen">

        @include('layouts.partials.navbar')

        <main class="p-8">

            {{ $slot }}

        </main>

    </div>

</div>

</body>

</html>