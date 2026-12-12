<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Throwable;

/**
 * Works out where the "Back to ..." button should go: the page the user
 * actually came from (e.g. a patient record or the dashboard), not always
 * the module's list.
 *
 *   $back = BackLink::resolve(route('appointments.index'), 'Appointments');
 *   $back['url'], $back['label']   ->  "Back to Patient Record"
 *
 * Forms carry the origin in a hidden "_back" field so it survives
 * validation errors, and controllers can return there after saving
 * with BackLink::redirectTarget().
 */
class BackLink
{
    /** Pages a user can be sent back to, with the button label. */
    private const LABELS = [
        'dashboard' => 'Dashboard',
        'patients.index' => 'Patients',
        'patients.show' => 'Patient Record',
        'appointments.index' => 'Appointments',
        'treatment-records.index' => 'Treatment Records',
        'dentists.index' => 'Dentists',
        'users.index' => 'Users',
        'logs.index' => 'Logs',
        'profile.show' => 'My Profile',
    ];

    /**
     * @return array{url: string, label: string}
     */
    public static function resolve(string $fallbackUrl, string $fallbackLabel): array
    {
        $request = request();

        $candidates = [
            old('_back'),
            $request->query('back'),
            url()->previous(),
        ];

        foreach ($candidates as $url) {
            if (! is_string($url) || $url === '') {
                continue;
            }

            $label = self::labelFor($url, $request);
            if ($label !== null) {
                return ['url' => $url, 'label' => $label];
            }
        }

        return ['url' => $fallbackUrl, 'label' => $fallbackLabel];
    }

    /**
     * Where to go after saving a form: the origin page if it is a safe one, else $default.
     */
    public static function redirectTarget(Request $request, string $default): string
    {
        $url = $request->input('_back');

        return is_string($url) && self::labelFor($url, $request) !== null ? $url : $default;
    }

    /**
     * Label for an internal page we may send the user back to, or null if not allowed.
     */
    private static function labelFor(string $url, Request $request): ?string
    {
        // Only our own pages (blocks links to other websites).
        $root = rtrim(url('/'), '/');
        if ($url !== $root && ! Str::startsWith($url, $root.'/') && ! Str::startsWith($url, $root.'?')) {
            return null;
        }

        // Not the page we are on right now.
        if (strtok($url, '?') === $request->url()) {
            return null;
        }

        try {
            $route = Route::getRoutes()->match(Request::create($url));
        } catch (Throwable) {
            return null;
        }

        return self::LABELS[$route->getName()] ?? null;
    }
}
