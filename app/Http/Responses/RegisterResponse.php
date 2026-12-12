<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

/**
 * Fortify logs new users in right after sign-up. New DENTALLY accounts are
 * "pending" until an admin approves them, so we log them straight back out
 * and return them to their portal's login page with a message.
 */
class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        $portal = $request->user()?->role ?? 'employee';

        Auth::guard(config('fortify.guard', 'web'))->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('portal.login', $portal)
            ->with('status', 'Account created! An admin will review your registration. You can log in once it is approved.');
    }
}
