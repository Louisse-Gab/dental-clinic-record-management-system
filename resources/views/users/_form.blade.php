{{--
    Shared add / edit user form. Expects $account (User). On edit, password is optional.
    Steps: 1 Role → 2 Account details (+ dentist info when Dentist is picked) → 3 Password
--}}
@php
    $editing = $account->exists;
    $dentist = $account->dentist ?? null;
@endphp

<div x-data="{ role: '{{ old('role', $account->role ?? 'employee') }}' }" class="space-y-6">

    <x-card step="1" title="Role" subtitle="Decides which portal this person logs in to.">
        <x-form-field label="Role" name="role" required class="[&>label]:sr-only">
            <div class="grid gap-3 sm:grid-cols-3">
                @foreach (config('clinic.portals') as $key => $portal)
                    <label class="relative flex cursor-pointer items-start gap-3 rounded-card border p-4 transition"
                           x-bind:class="role === '{{ $key }}' ? 'border-primary-600 bg-primary-50 ring-2 ring-primary-100' : 'border-line hover:bg-slate-50'">
                        <input type="radio" name="role" value="{{ $key }}" x-model="role" class="mt-1 border-slate-300 text-primary-700 focus:ring-primary-500">
                        <span>
                            <span class="flex items-center gap-1.5 text-sm font-extrabold text-slate-800">
                                <x-icon :name="$portal['icon']" class="size-4 text-primary-700" />
                                {{ $portal['label'] }}
                            </span>
                            <span class="mt-0.5 block text-xs text-slate-600">{{ $portal['tagline'] }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        </x-form-field>
    </x-card>

    <x-card step="2" title="Account Details" subtitle="Name and login details.">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-form-field label="First Name" name="first_name" required>
                <x-input id="first_name" name="first_name" type="text" class="block w-full" :value="old('first_name', $account->first_name)" placeholder="Juan" />
            </x-form-field>

            <x-form-field label="Last Name" name="last_name" required>
                <x-input id="last_name" name="last_name" type="text" class="block w-full" :value="old('last_name', $account->last_name)" placeholder="Dela Cruz" />
            </x-form-field>

            <x-form-field label="Username" name="username" required hint="Used to log in. Dentists use name@dentist (e.g. juan@dentist); others e.g. juan.delacruz.">
                <x-input id="username" name="username" type="text" class="block w-full" :value="old('username', $account->username)"
                         x-bind:placeholder="role === 'dentist' ? 'juan@dentist' : 'juan.delacruz'" placeholder="juan.delacruz" />
            </x-form-field>

            <x-form-field label="Email" name="email" required>
                <x-input id="email" name="email" type="email" class="block w-full" :value="old('email', $account->email)" placeholder="juan@example.com" />
            </x-form-field>
        </div>

        {{-- Only for dentists --}}
        <div x-show="role === 'dentist'" x-transition x-cloak class="mt-6 rounded-card border border-accent-200 bg-accent-50 p-5">
            <h3 class="font-display text-base font-extrabold text-slate-800">Dentist Information</h3>
            <p class="text-sm text-accent-800">Saved to the Dentist table and linked to this account.</p>

            <div class="mt-4 grid gap-5 sm:grid-cols-2">
                <x-form-field label="Specialization" name="specialization" required>
                    <x-combobox name="specialization" :options="config('clinic.specializations')"
                                :value="old('specialization', $dentist->specialization ?? ($account->registration_details['specialization'] ?? ''))" placeholder="e.g. Orthodontics" />
                </x-form-field>

                <x-form-field label="Contact Number" name="contact_information" required>
                    <x-input id="contact_information" name="contact_information" type="tel" class="block w-full"
                             :value="old('contact_information', $dentist->contact_information ?? ($account->registration_details['contact_information'] ?? ''))" placeholder="0917 123 4567" />
                </x-form-field>
            </div>
        </div>
    </x-card>

    <x-card step="3" :title="$editing ? 'Change Password' : 'Password'" :subtitle="$editing ? 'Leave blank to keep the current password.' : 'At least 8 characters.'">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-form-field label="Password" name="password" :required="! $editing">
                <x-input id="password" name="password" type="password" class="block w-full" autocomplete="new-password" />
            </x-form-field>

            <x-form-field label="Confirm Password" name="password_confirmation" :required="! $editing">
                <x-input id="password_confirmation" name="password_confirmation" type="password" class="block w-full" autocomplete="new-password" />
            </x-form-field>
        </div>
    </x-card>
</div>
