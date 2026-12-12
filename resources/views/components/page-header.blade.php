{{--
    Page title bar. Put it in the layout's header slot:
    <x-slot name="header">
        <x-page-header title="Patients" subtitle="All registered patients">
            <x-slot name="actions">
                <x-link-button href="{{ route('patients.create') }}" icon="plus">Add Patient</x-link-button>
            </x-slot>
        </x-page-header>
    </x-slot>
    Optional: eyebrow="Tuesday, November 10" (small line above the title)
--}}
@props(['title', 'subtitle' => null, 'eyebrow' => null])

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div>
        @if ($eyebrow)
            <p class="text-sm font-bold text-slate-500">{{ $eyebrow }}</p>
        @endif
        <h1 class="font-display text-[1.75rem] font-extrabold leading-tight text-slate-900">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>

    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">
            {{ $actions }}
        </div>
    @endisset
</div>
