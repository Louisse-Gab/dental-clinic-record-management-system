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

        @livewireStyles
    </head>
    {{--
        Sidebar state (Alpine):
          navOpen   = sidebar drawer open on phones/tablets
          navPinned = sidebar shown on desktop (remembered in this browser)
    --}}
    <body class="bg-canvas font-sans text-base text-slate-900 antialiased"
          x-data="{
              navOpen: false,
              navPinned: true,
              init() {
                  try { this.navPinned = localStorage.getItem('dentally.sidebar') !== 'closed'; } catch (e) {}
                  this.$watch('navPinned', value => {
                      try { localStorage.setItem('dentally.sidebar', value ? 'open' : 'closed'); } catch (e) {}
                  });
              },
          }"
          x-on:keydown.escape.window="navOpen = false">
        <x-banner />

        <div class="min-h-screen">
            {{-- Sidebar + top bar --}}
            @livewire('navigation-menu')

            <div class="transition-[padding] duration-200 lg:pl-72" x-bind:class="{ 'lg:!pl-0': ! navPinned }">
                {{-- Page heading (use <x-page-header> inside the "header" slot) --}}
                @if (isset($header))
                    <header class="px-4 pt-6 sm:px-6 sm:pt-8 lg:px-8">
                        {{ $header }}
                    </header>
                @endif

                {{-- Success / error messages after an action --}}
                <x-flash />

                <main class="pb-10">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @stack('modals')

        @livewireScripts
    </body>
</html>
