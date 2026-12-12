{{--
    Text input with a leading icon, a red state when invalid, its own error message,
    and a show/hide toggle for passwords.
    Usage: <x-auth-input name="email" type="email" icon="mail" placeholder="you@example.com" />
--}}
@props(['name', 'type' => 'text', 'icon' => null])

@php
    $hasError = $errors->has($name);
    $isPassword = $type === 'password';

    $classes = 'block w-full rounded-control border bg-surface py-3 text-[15px] text-slate-900 placeholder:text-slate-400 shadow-sm transition focus:outline-none focus:ring-4 '
        .($icon ? 'pl-11 ' : 'pl-4 ')
        .($isPassword ? 'pr-11 ' : 'pr-4 ')
        .($hasError
            ? 'border-danger-400 focus:border-danger-500 focus:ring-danger-100'
            : 'border-slate-300 focus:border-primary-500 focus:ring-primary-100');
@endphp

<div class="relative" @if ($isPassword) x-data="{ show: false }" @endif>
    @if ($icon)
        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 {{ $hasError ? 'text-danger-500' : 'text-slate-400' }}">
            <x-icon :name="$icon" class="size-5" />
        </span>
    @endif

    <input
        name="{{ $name }}"
        @if ($isPassword) type="password" x-bind:type="show ? 'text' : 'password'" @else type="{{ $type }}" @endif
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
        {{ $attributes->merge(['id' => $name, 'class' => $classes]) }}
    >

    @if ($isPassword)
        <button type="button" x-on:click="show = ! show" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-500 hover:text-primary-700 focus:text-primary-700 focus:outline-none" x-bind:aria-label="show ? 'Hide password' : 'Show password'">
            <span x-show="! show"><x-icon name="eye" class="size-5" /></span>
            <span x-show="show" x-cloak><x-icon name="eye-slash" class="size-5" /></span>
        </button>
    @endif
</div>

@error($name)
    <p id="{{ $name }}-error" class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>
@enderror
