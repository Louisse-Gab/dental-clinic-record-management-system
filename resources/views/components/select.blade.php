{{--
    Dropdown matching the input style.
    <x-select name="dentist_id" :options="$dentists->pluck('dentist_name', 'dentist_id')" :selected="old('dentist_id')" placeholder="Choose a dentist" />
--}}
@props(['options' => [], 'selected' => null, 'placeholder' => 'Select an option'])

@php
    $invalid = $attributes->has('name') && $errors->has($attributes->get('name'));
@endphp

<select {{ $attributes->merge(['class' => 'block w-full rounded-control py-2.5 text-sm shadow-sm focus:ring-4 '.($invalid ? 'border-danger-400 focus:border-danger-500 focus:ring-danger-100' : 'border-slate-300 focus:border-primary-500 focus:ring-primary-100')]) }}>
    <option value="" disabled @selected(blank($selected))>{{ $placeholder }}</option>
    @foreach ($options as $value => $label)
        <option value="{{ $value }}" @selected((string) $selected === (string) $value)>{{ $label }}</option>
    @endforeach
</select>
