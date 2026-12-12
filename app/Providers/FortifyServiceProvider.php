<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Http\Responses\RegisterResponse;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // After sign-up: log the new (pending) user out and send them back to their portal's login page.
        $this->app->singleton(RegisterResponseContract::class, RegisterResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        /*
         * "Confirm your password" (before turning on two-factor authentication, etc.).
         * Our login form uses a "login" field (username OR email), which is not a
         * column in the users table, so check the password against the signed-in user directly.
         */
        Fortify::confirmPasswordsUsing(function (User $user, ?string $password) {
            return is_string($password) && Hash::check($password, $user->password);
        });

        /*
         * Portal login.
         * 1. Find the account by username OR email ("login" field).
         * 2. Check the password.
         * 3. Check the account belongs to the portal being used (hidden "portal" field).
         * 4. Check the account has been approved by the admin.
         */
        Fortify::authenticateUsing(function (Request $request) {
            $login = Str::lower(trim((string) $request->input('login')));
            $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

            $user = User::where($field, $login)->first();

            if (! $user || ! Hash::check((string) $request->input('password'), $user->password)) {
                if ($user) {
                    ActivityLog::record('Failed login attempt (wrong password)', $user->id);
                }

                return null; // Fortify shows "These credentials do not match our records."
            }

            $portals = config('clinic.portals');
            $portal = $request->input('portal');

            if (isset($portals[$portal]) && $user->role !== $portal) {
                ActivityLog::record("Tried to log in through the {$portals[$portal]['portal']}", $user->id);

                $correct = $portals[$user->role]['label'] ?? ucfirst($user->role);

                throw ValidationException::withMessages([
                    'login' => "This account doesn't have access to the {$portals[$portal]['portal']}. Please use the {$correct} Login.",
                ]);
            }

            if ($user->status === User::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'login' => 'Your account is still waiting for admin approval. Please try again later.',
                ]);
            }

            if ($user->status === User::STATUS_REJECTED) {
                throw ValidationException::withMessages([
                    'login' => 'Your registration was not approved. Please contact the clinic administrator.',
                ]);
            }

            return $user;
        });

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        RateLimiter::for('passkeys', function (Request $request) {
            $credentialId = $request->input('credential.id');

            return Limit::perMinute(10)->by(
                ($credentialId ?: $request->session()->getId()).'|'.$request->ip()
            );
        });
    }
}
