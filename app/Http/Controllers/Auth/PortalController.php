<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Shows the login / sign-up page of a portal (admin, dentist, employee).
 * The forms submit to Fortify's normal /login and /register endpoints,
 * with a hidden "portal" field so the system knows which portal was used.
 */
class PortalController extends Controller
{
    public function login(Request $request, string $portal): View
    {
        $portals = config('clinic.portals');

        abort_unless(isset($portals[$portal]), 404);

        return view('auth.login', [
            'portal' => $portal,
            'current' => $portals[$portal],
            'portals' => $portals,
        ]);
    }

    public function register(Request $request, string $portal): View
    {
        $portals = config('clinic.portals');

        abort_unless(isset($portals[$portal]) && $portals[$portal]['signup'], 404);

        return view('auth.register', [
            'portal' => $portal,
            'current' => $portals[$portal],
            'portals' => collect($portals)->filter(fn ($p) => $p['signup'])->all(),
        ]);
    }
}
