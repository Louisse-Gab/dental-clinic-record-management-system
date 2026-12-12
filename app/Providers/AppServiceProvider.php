<?php

namespace App\Providers;

use App\Models\ActivityLog;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // On the live site (HTTPS), make every generated link and asset HTTPS too,
        // so browsers never block the CSS/JS as "mixed content".
        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Write authentication activity to the logs table.
        Event::listen(Registered::class, function (Registered $event) {
            ActivityLog::record("Signed up as {$event->user->roleLabel()} (waiting for approval)", $event->user->id);
        });

        Event::listen(Login::class, function (Login $event) {
            // Fortify briefly logs in brand-new (pending) accounts; don't count that as a login.
            if (! $event->user->isActive()) {
                return;
            }

            ActivityLog::record("Logged in to the {$event->user->portalName()}", $event->user->id);

            // Remember the portal so "/" and logout return to the right login page.
            Cookie::queue('dentally_portal', $event->user->role, 60 * 24 * 365);
        });

        Event::listen(Logout::class, function (Logout $event) {
            if ($event->user && $event->user->isActive()) {
                ActivityLog::record('Logged out', $event->user->id);
            }
        });
    }
}
