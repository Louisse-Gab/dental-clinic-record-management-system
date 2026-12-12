{{--
    DENTALLY tooth mark. Colors follow theme.css.
    <x-application-mark class="size-10" />           blue tile, white tooth
    <x-application-mark class="size-10" :inverted="true" />  white tile, blue tooth (for blue backgrounds)
--}}
@props(['inverted' => false])

@php
    $tile = $inverted ? 'rgb(255 255 255)' : 'rgb(var(--color-primary-700))';
    $tooth = $inverted ? 'rgb(var(--color-primary-700))' : 'rgb(255 255 255)';
    $shine = $inverted ? 'rgb(var(--color-primary-200))' : 'rgb(var(--color-primary-200))';
@endphp

<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" {{ $attributes }}>
    <rect width="48" height="48" rx="12" style="fill: {{ $tile }}"/>
    <path d="M17 9.5c-4.4 0-7.5 3.4-7.5 8 0 4.9 2.6 7.6 3.5 12.6.9 5.3 1.7 9.9 4.4 9.9 2.6 0 2.8-4.7 3.6-8.2.4-1.8 1.4-2.8 3-2.8s2.6 1 3 2.8c.8 3.5 1 8.2 3.6 8.2 2.7 0 3.5-4.6 4.4-9.9.9-5 3.5-7.7 3.5-12.6 0-4.6-3.1-8-7.5-8-2.9 0-4.6 1.7-7 1.7s-4.1-1.7-7-1.7z" style="fill: {{ $tooth }}"/>
    <path d="M30.5 14.5c1.6.4 2.8 1.7 3 3.4" stroke-width="2" stroke-linecap="round" style="stroke: {{ $shine }}"/>
</svg>
