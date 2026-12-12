{{--
    Round profile picture. Shows the dentist photo when there is one, otherwise initials.
    <x-avatar :user="$user" class="size-10" />            (a login account)
    <x-avatar :dentist="$dentist" class="size-12" />      (a dentist record)
--}}
@props(['user' => null, 'dentist' => null])

@php
    $dentist ??= $user?->dentist;
    $url = $dentist?->photoUrl();
    $name = $user?->name ?? $dentist?->dentist_name ?? '';
    $initials = $user?->initials()
        ?? collect(explode(' ', trim(preg_replace('/^Dr\.?\s+/i', '', $name))))
            ->filter()->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');
@endphp

@if ($url)
    <img src="{{ $url }}" alt="Photo of {{ $name }}" loading="lazy"
         {{ $attributes->merge(['class' => 'shrink-0 rounded-full object-cover ring-2 ring-white']) }}>
@else
    @php $textSize = str_contains((string) $attributes->get('class'), 'text-') ? '' : ' text-sm'; @endphp
    <span {{ $attributes->merge(['class' => 'flex shrink-0 items-center justify-center rounded-full bg-primary-700 font-bold uppercase text-white'.$textSize]) }} aria-hidden="true">{{ $initials ?: '?' }}</span>
@endif
