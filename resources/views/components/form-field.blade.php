{{--
    Label + input + error message, for every create/edit form.

    <x-form-field label="Patient Name" name="patient_name" required>
        <x-input id="patient_name" name="patient_name" type="text" class="w-full" :value="old('patient_name', $patient->patient_name ?? '')" />
    </x-form-field>

    <x-form-field label="Gender" name="gender" required>
        <x-select id="gender" name="gender" :options="['Male' => 'Male', 'Female' => 'Female']" :selected="old('gender')" />
    </x-form-field>

    Optional: hint="Format: 09XX XXX XXXX"
--}}
@props(['label', 'name', 'required' => false, 'hint' => null])

<div {{ $attributes }}>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-bold text-slate-700">
        {{ $label }}
        @if ($required)
            <span class="text-danger-600" aria-hidden="true">*</span>
        @endif
    </label>

    {{ $slot }}

    @if ($hint && ! $errors->has($name))
        <p class="mt-1.5 text-xs text-slate-500">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>
    @enderror
</div>
