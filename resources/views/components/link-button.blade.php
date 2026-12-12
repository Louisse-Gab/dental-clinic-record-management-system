{{--
    A link styled as a button.
    <x-link-button href="..." icon="plus">Add Patient</x-link-button>
    <x-link-button href="..." variant="secondary">Cancel</x-link-button>
    Variants: primary (default), secondary, danger
--}}
@props(['variant' => 'primary', 'icon' => null])

@php
    $styles = [
        'primary' => 'bg-primary-700 text-white hover:bg-primary-800 focus:ring-primary-300',
        'secondary' => 'bg-surface text-slate-700 border border-slate-300 hover:bg-slate-50 focus:ring-primary-100',
        'danger' => 'bg-danger-600 text-white hover:bg-danger-700 focus:ring-danger-300',
    ];
@endphp

<a {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 rounded-control px-4 py-2.5 text-sm font-bold shadow-sm transition focus:outline-none focus:ring-4 '.($styles[$variant] ?? $styles['primary'])]) }}>
    @if ($icon)
        <x-icon :name="$icon" class="size-4" />
    @endif
    {{ $slot }}
</a>
