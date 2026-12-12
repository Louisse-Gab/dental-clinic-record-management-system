{{--
    Portal login page: /admin/login, /dentist/login, /employee/login
    Variables (from PortalController): $portal, $current, $portals
--}}
<x-guest-layout>
    <x-slot name="title">{{ $current['label'] }} Login</x-slot>

    <x-authentication-card :heading="$current['label'].' Login'" :subheading="$current['tagline']">
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-slot name="top">
            <x-portal-badge :portal="$current" />
        </x-slot>

        @session('status')
            <div class="mb-5 flex items-start gap-2 rounded-control border border-success-200 bg-success-50 px-4 py-3 text-sm font-semibold text-success-800">
                <x-icon name="check-circle" class="mt-0.5 size-5 shrink-0" />
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
            @csrf
            <input type="hidden" name="portal" value="{{ $portal }}">

            <div>
                <x-label for="login" value="{{ __('Email or Username') }}" class="mb-1.5" />
                <x-auth-input name="login" icon="user" :value="old('login')" required autofocus autocomplete="username" placeholder="Enter your email or username" />
            </div>

            <div>
                <div class="mb-1.5 flex items-baseline justify-between">
                    <x-label for="password" value="{{ __('Password') }}" />
                    {{-- The reset link is emailed, so only offer it when a real mailer is set up (MAIL_MAILER is not "log"). --}}
                    @if (Route::has('password.request') && ! in_array(config('mail.default'), ['log', 'array'], true))
                        <a class="rounded text-sm font-bold text-primary-700 hover:text-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500" href="{{ route('password.request') }}">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>
                <x-auth-input name="password" type="password" icon="lock" required autocomplete="current-password" placeholder="Enter your password" />
            </div>

            @if (in_array(config('mail.default'), ['log', 'array'], true))
                <p class="-mt-2 text-xs text-slate-500">Forgot your password? Ask the clinic administrator to reset it for you.</p>
            @endif

            <label for="remember_me" class="flex items-center">
                <x-checkbox id="remember_me" name="remember" />
                <span class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
            </label>

            <x-button class="w-full justify-center py-3">
                <x-icon :name="$current['icon']" class="size-4" />
                Log in to {{ $current['portal'] }}
            </x-button>
        </form>

        <x-slot name="footer">
            @if ($current['signup'])
                <p>
                    Don't have an account?
                    <a href="{{ route('portal.register', $portal) }}" class="font-bold text-primary-700 hover:text-primary-900">Sign up</a>
                </p>
                <p class="mt-1 text-xs text-slate-500">New sign-ups are reviewed by the clinic administrator before first login.</p>

                {{-- Cross-link between the Dentist and Employee logins (the Admin login is never linked) --}}
                @php $other = $portal === 'dentist' ? 'employee' : 'dentist'; @endphp
                <p class="mt-4 text-sm text-slate-600">
                    Are you {{ $other === 'employee' ? 'an employee' : 'a dentist' }}?
                    <a href="{{ route('portal.login', $other) }}" class="font-bold text-primary-700 underline hover:text-primary-900">Log in here</a>
                </p>
            @else
                <p class="text-sm text-slate-500">Admin accounts are created by the clinic administrator.</p>
            @endif
        </x-slot>
    </x-authentication-card>
</x-guest-layout>
