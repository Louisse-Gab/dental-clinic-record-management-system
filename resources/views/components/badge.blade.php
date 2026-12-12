{{--
    Status pill.  <x-badge color="green">Completed</x-badge>
    Colors: blue, sky, green, amber, red, slate (old names still work)
    Suggested meaning: green = done/active, amber = pending/scheduled,
    red = cancelled/error, blue = info/role, slate = neutral

    Add :dot="true" for a dot-style status (colored dot + text, no pill):
    <x-badge color="green" :dot="true">Active</x-badge>
--}}
@props(['color' => 'slate', 'dot' => false])

@php
    $pill = [
        'blue' => 'bg-primary-100 text-primary-800',
        'sky' => 'bg-accent-100 text-accent-800',
        'green' => 'bg-success-100 text-success-800',
        'amber' => 'bg-warning-100 text-warning-800',
        'red' => 'bg-danger-100 text-danger-800',
        'slate' => 'bg-slate-100 text-slate-700',
    ];
    $dotText = [
        'blue' => ['text-primary-800', 'bg-primary-500'],
        'sky' => ['text-accent-800', 'bg-accent-500'],
        'green' => ['text-success-800', 'bg-success-500'],
        'amber' => ['text-warning-800', 'bg-warning-500'],
        'red' => ['text-danger-800', 'bg-danger-500'],
        'slate' => ['text-slate-700', 'bg-slate-400'],
    ];
@endphp

@if ($dot)
    @php [$text, $fill] = $dotText[$color] ?? $dotText['slate']; @endphp
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 text-sm font-bold '.$text]) }}>
        <span class="size-2 rounded-full {{ $fill }}"></span>
        {{ $slot }}
    </span>
@else
    <span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-extrabold '.($pill[$color] ?? $pill['slate'])]) }}>
        {{ $slot }}
    </span>
@endif
