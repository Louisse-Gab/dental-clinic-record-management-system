<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title.' | ' : '' }}DENTALLY</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        {{-- Styles, fonts (bundled) and scripts --}}
        @vite(['resources/css/theme.css', 'resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="bg-canvas font-sans text-base text-slate-900 antialiased">
        <div>
            {{ $slot }}
        </div>

        @livewireScripts
    </body>
</html>
