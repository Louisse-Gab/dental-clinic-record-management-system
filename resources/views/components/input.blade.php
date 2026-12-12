@props(['disabled' => false])

{{-- Standard text input. Turns red automatically when its "name" has a validation error. --}}
@php
    $invalid = $attributes->has('name') && $errors->has($attributes->get('name'));
@endphp

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-control py-2.5 text-sm shadow-sm placeholder:text-slate-400 focus:ring-4 disabled:bg-slate-100 '.($invalid ? 'border-danger-400 focus:border-danger-500 focus:ring-danger-100' : 'border-slate-300 focus:border-primary-500 focus:ring-primary-100')]) !!}>
