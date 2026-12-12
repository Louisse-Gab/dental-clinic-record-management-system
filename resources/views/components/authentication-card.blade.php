{{--
    Split auth card used by login, sign-up, forgot/reset password, etc.
    Left: solid brand panel (logo, headline, what DENTALLY does). Right: the form.
    Optional props: heading, subheading. Optional slots: top (above the heading), footer.
--}}
@props(['heading' => null, 'subheading' => null])

<div class="min-h-screen bg-slate-100 px-4 py-8 sm:px-6 lg:flex lg:items-center lg:justify-center">
    <div class="mx-auto grid w-full max-w-5xl overflow-hidden rounded-3xl border border-line bg-surface shadow-2xl shadow-slate-400/20 lg:min-h-[640px] lg:grid-cols-2">

        {{-- Brand panel --}}
        <aside class="relative hidden flex-col gap-10 overflow-hidden bg-primary-700 px-10 py-10 text-white lg:flex">
            <a href="/" class="flex items-center gap-3">
                <x-application-mark class="size-10" :inverted="true" />
                <span class="font-display text-2xl font-extrabold tracking-wide">DENTALLY</span>
            </a>

            <div>
                <h2 class="font-display text-[2.75rem] font-extrabold leading-[1.1]">Every smile<br>has a story.</h2>
                <p class="mt-3 font-display text-2xl font-bold text-accent-200">Keep it on record.</p>
                <p class="mt-4 max-w-sm text-[15px] leading-relaxed text-primary-100">
                    Smarter records for brighter smiles. DENTALLY keeps patient profiles, appointments and treatment history organized, so your clinic can focus on care.
                </p>
            </div>

            <ul class="space-y-3 text-sm font-bold">
                @foreach ([
                    ['users', 'Patient profiles in one place'],
                    ['calendar', 'Appointments, booked in seconds'],
                    ['clipboard', 'Full treatment history per patient'],
                ] as [$icon, $text])
                    <li class="flex items-center gap-3 rounded-xl bg-white/10 px-4 py-3">
                        <x-icon :name="$icon" class="size-5 text-accent-200" />
                        {{ $text }}
                    </li>
                @endforeach
            </ul>

            <p class="mt-auto text-xs text-primary-200">&copy; {{ date('Y') }} DENTALLY Clinic Record System</p>

            {{-- decorative sparkle --}}
            <svg class="pointer-events-none absolute -right-6 top-24 size-24 text-white/10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0c.6 6.2 5.8 11.4 12 12-6.2.6-11.4 5.8-12 12-.6-6.2-5.8-11.4-12-12C6.2 11.4 11.4 6.2 12 0Z"/></svg>
        </aside>

        {{-- Form panel --}}
        <main class="flex flex-col px-6 py-10 sm:px-12">
            {{-- Logo on small screens --}}
            <div class="mb-8 lg:hidden">
                {{ $logo }}
            </div>

            <div class="my-auto w-full">
                @isset($top)
                    <div class="mb-3">{{ $top }}</div>
                @endisset

                @if ($heading)
                    <h1 class="font-display text-3xl font-extrabold text-slate-900">{{ $heading }}</h1>
                @endif
                @if ($subheading)
                    <p class="mt-2 text-[15px] text-slate-500">{{ $subheading }}</p>
                @endif

                <div class="{{ $heading ? 'mt-8' : '' }}">
                    {{ $slot }}
                </div>
            </div>

            @isset($footer)
                <div class="mt-10 text-center text-sm text-slate-600">
                    {{ $footer }}
                </div>
            @endisset
        </main>
    </div>
</div>
