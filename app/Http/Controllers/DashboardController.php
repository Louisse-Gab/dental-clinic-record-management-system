<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Patient;
use App\Models\TreatmentRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * One dashboard for every role; what it shows depends on the role.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        /* ---------- Summary cards ---------- */
        $stats = [
            ['label' => 'Patients', 'icon' => 'users', 'value' => Patient::count()],
            ['label' => "Today's Appointments", 'icon' => 'calendar', 'value' => Appointment::whereDate('appointment_date', today())->count()],
        ];

        if ($user->hasRole('admin', 'dentist')) {
            $stats[] = [
                'label' => $user->isDentist() ? 'My Treatment Records' : 'Treatment Records',
                'icon' => 'clipboard',
                'value' => TreatmentRecord::visibleTo($user)->count(),
            ];
        }

        if ($user->isAdmin()) {
            $stats[] = ['label' => 'Dentists', 'icon' => 'badge', 'value' => Dentist::count()];
            $stats[] = [
                'label' => 'Pending Approvals',
                'icon' => 'shield',
                'value' => User::where('status', User::STATUS_PENDING)->count(),
                'href' => route('users.index', ['status' => 'pending']),
            ];
        }

        /* ---------- Quick actions (buttons appear once the route exists) ---------- */
        $quickActions = collect([
            ['label' => 'New Appointment', 'route' => 'appointments.create', 'roles' => ['admin', 'dentist', 'employee']],
            ['label' => 'Add Patient', 'route' => 'patients.create', 'roles' => ['admin', 'dentist', 'employee']],
            ['label' => 'Add Treatment', 'route' => 'treatment-records.create', 'roles' => ['admin', 'dentist']],
        ])->filter(fn ($a) => in_array($user->role, $a['roles'], true))->values();

        /* ---------- Upcoming appointments (a dentist sees only their own) ---------- */
        $upcoming = Appointment::with(['patient', 'dentist'])
            ->where('appointment_date', '>=', now()->startOfDay())
            ->when($user->isDentist(), fn ($q) => $q->where('dentist_id', optional($user->dentist)->dentist_id))
            ->orderBy('appointment_date')
            ->limit(6)
            ->get();

        /* ---------- Recent activity (admin only) ---------- */
        $recentLogs = $user->isAdmin()
            ? ActivityLog::with('user')->latest('date_time')->limit(6)->get()
            : collect();

        $hour = now()->hour;
        $greeting = ($hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening'))
            .', '.($user->first_name ?: $user->name).'!';

        return view('dashboard', compact('user', 'greeting', 'stats', 'quickActions', 'upcoming', 'recentLogs'));
    }
}
