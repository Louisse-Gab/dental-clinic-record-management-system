{{--
    Portal sign-up page: /dentist/register, /employee/register (no admin sign-up)
    Variables (from PortalController): $portal, $current, $portals
--}}
<x-guest-layout>
    <x-slot name="title">{{ $current['label'] }} Sign Up</x-slot>

    <x-authentication-card :heading="$current['label'].' Sign Up'" subheading="Your account will be active once the clinic admin approves it.">
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-slot name="top">
            <x-portal-badge :portal="$current" />
        </x-slot>

        @error('portal')
            <p class="mb-4 rounded-control bg-danger-50 px-4 py-3 text-sm text-danger-700">{{ $message }}</p>
        @enderror

        <form method="POST" action="{{ route('register') }}" class="space-y-5" novalidate>
            @csrf
            <input type="hidden" name="portal" value="{{ $portal }}">

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <x-label for="first_name" value="{{ __('First Name') }}" class="mb-1.5" />
                    <x-auth-input name="first_name" icon="user" :value="old('first_name')" required autofocus autocomplete="given-name" placeholder="Juan" />
                </div>
                <div>
                    <x-label for="last_name" value="{{ __('Last Name') }}" class="mb-1.5" />
                    <x-auth-input name="last_name" icon="user" :value="old('last_name')" required autocomplete="family-name" placeholder="Dela Cruz" />
                </div>
            </div>

            <div>
                <x-label for="email" value="{{ __('Email') }}" class="mb-1.5" />
                <x-auth-input name="email" type="email" icon="mail" :value="old('email')" required autocomplete="email" placeholder="Enter your email" />
            </div>

            @if ($portal === 'dentist')
                <div class="grid gap-5 rounded-card border border-accent-200 bg-accent-50 p-4 sm:grid-cols-2">
                    <div>
                        <x-label for="specialization" value="{{ __('Specialization') }}" class="mb-1.5" />
                        <x-combobox name="specialization" icon="badge" size="lg" :options="config('clinic.specializations')"
                                    :value="old('specialization')" required placeholder="e.g. Orthodontics" />
                        @error('specialization')
                            <p class="mt-1.5 text-sm text-danger-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <x-label for="contact_information" value="{{ __('Contact Number') }}" class="mb-1.5" />
                        <x-auth-input name="contact_information" type="tel" icon="phone" :value="old('contact_information')" required autocomplete="tel" placeholder="0917 123 4567" />
                    </div>
                </div>
            @endif

            <div>
                <x-label for="password" value="{{ __('Password') }}" class="mb-1.5" />
                <x-auth-input name="password" type="password" icon="lock" required autocomplete="new-password" placeholder="At least 8 characters" />
            </div>

            <div>
                <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" class="mb-1.5" />
                <x-auth-input name="password_confirmation" type="password" icon="lock" required autocomplete="new-password" placeholder="Re-enter your password" />
            </div>


            <x-button class="w-full justify-center py-3">
                Sign Up as {{ $current['label'] }}
            </x-button>

            <p class="text-center text-xs text-slate-500">
                Your username is created from your name. You'll see it on your profile after approval.
            </p>
        </form>

        <x-slot name="footer">
            Already have an account?
            <a href="{{ route('portal.login', $portal) }}" class="font-bold text-primary-700 hover:text-primary-900">Log in</a>
        </x-slot>
    </x-authentication-card>
</x-guest-layout>
