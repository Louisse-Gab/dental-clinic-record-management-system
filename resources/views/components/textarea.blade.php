{{--
    Multi-line input matching the input style.
    <x-textarea name="treatment_details" rows="4">{{ old('treatment_details') }}</x-textarea>
--}}
@php
    $invalid = $attributes->has('name') && $errors->has($attributes->get('name'));
@endphp

<textarea {{ $attributes->merge(['rows' => 4, 'class' => 'block w-full rounded-control text-sm shadow-sm placeholder:text-slate-400 focus:ring-4 '.($invalid ? 'border-danger-400 focus:border-danger-500 focus:ring-danger-100' : 'border-slate-300 focus:border-primary-500 focus:ring-primary-100')]) }}>{{ $slot }}</textarea>
