{{--
    Small "Dentist Portal" pill shown above the login / sign-up heading.
    Each portal has its own color so the three login pages are easy to tell apart.
    <x-portal-badge :portal="$current" />
--}}
@props(['portal'])

@php
    $colors = [
        'Admin' => 'bg-slate-800 text-white',
        'Dentist' => 'bg-accent-100 text-accent-800',
        'Employee' => 'bg-primary-50 text-primary-700',
    ];
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-extrabold uppercase tracking-wider {{ $colors[$portal['label']] ?? $colors['Employee'] }}">
    <x-icon :name="$portal['icon']" class="size-4" />
    {{ $portal['portal'] }}
</span>
