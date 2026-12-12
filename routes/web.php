<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\PortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DentistController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TreatmentRecordController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portals (guests)
|--------------------------------------------------------------------------
| Each role has its own login page:  /admin/login  /dentist/login  /employee/login
| Dentists and employees can sign up: /dentist/register  /employee/register
| The forms post to Fortify's /login and /register with a hidden "portal" field.
*/

// Last portal used on this browser (set at login), otherwise the Employee portal.
$lastPortal = function (Request $request): string {
    $portal = $request->cookie('dentally_portal');

    return array_key_exists((string) $portal, config('clinic.portals')) ? $portal : 'employee';
};

Route::get('/', function (Request $request) use ($lastPortal) {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('portal.login', $lastPortal($request));
});

Route::middleware('guest')->group(function () use ($lastPortal) {
    // Replace Fortify's single login/sign-up pages with the portal pages.
    Route::get('/login', fn (Request $request) => redirect()->route('portal.login', $lastPortal($request)))->name('login');
    Route::get('/register', fn () => redirect()->route('portal.register', 'employee'))->name('register');

    Route::get('/{portal}/login', [PortalController::class, 'login'])
        ->whereIn('portal', ['admin', 'dentist', 'employee'])
        ->name('portal.login');

    Route::get('/{portal}/register', [PortalController::class, 'register'])
        ->whereIn('portal', ['dentist', 'employee'])
        ->name('portal.register');
});

/*
|--------------------------------------------------------------------------
| Inside the portals (logged in + approved accounts only)
|--------------------------------------------------------------------------
*/
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'active',
])->group(function () {

    // All roles
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    /*
    |----------------------------------------------------------------------
    | Module routes
    |----------------------------------------------------------------------
    | Route names match config/clinic.php so the menu links appear:
    | patients.index, appointments.index, treatment-records.index,
    | dentists.index, users.index, logs.index
    */

    // Admin + Dentist + Employee: Patients (Jester), Appointments (Lewis)
    // Employee limits (add/view only) are enforced inside each controller.
    Route::middleware('role:admin,dentist,employee')->group(function () {
        Route::resource('patients', PatientController::class);
        Route::resource('appointments', AppointmentController::class);
    });

    // Admin + Dentist: Treatment Records (Vincent), and Complete / Reopen Visit on appointments
    Route::middleware('role:admin,dentist')->group(function () {
        Route::patch('appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
        Route::patch('appointments/{appointment}/reopen', [AppointmentController::class, 'reopen'])->name('appointments.reopen');

        Route::resource('treatment-records', TreatmentRecordController::class);
    });

    // Admin only: Users + approvals and Logs (Louisse), Dentists (Lewis)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::patch('users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
        Route::patch('users/{user}/reject', [UserController::class, 'reject'])->name('users.reject');

        Route::resource('dentists', DentistController::class);
        Route::get('logs', [LogController::class, 'index'])->name('logs.index');
    });
});
