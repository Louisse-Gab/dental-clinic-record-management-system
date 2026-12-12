<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Support\BackLink;
use App\Models\Appointment;
use App\Models\Dentist;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Appointments module.
 *  Admin    -> add, edit, view, delete (all appointments)
 *  Dentist  -> add, edit, view (all appointments; the list opens on "My Appointments")
 *  Employee -> add, and a read-only list so the front desk can see the schedule
 *
 * A dentist cannot be booked twice within 30 minutes.
 */
class AppointmentController extends Controller
{
    private const SLOT_MINUTES = 30;

    private const VIEWS = ['upcoming' => 'Upcoming', 'today' => 'Today', 'past' => 'Past', 'completed' => 'Completed', 'all' => 'All'];

    public function index(Request $request): View
    {
        $user = $request->user();
        $view = array_key_exists($request->query('view'), self::VIEWS) ? $request->query('view') : 'upcoming';
        $search = trim((string) $request->query('search'));
        $myDentistId = $user->isDentist() ? optional($user->dentist)->dentist_id : null;

        // Dentists start on their own schedule and can switch to the whole clinic's.
        $mine = $user->isDentist() && $request->query('scope', 'mine') === 'mine';
        $dentistId = $mine ? $myDentistId : ($request->integer('dentist') ?: null);

        $base = Appointment::query()
            ->when($mine, fn ($q) => $q->where('dentist_id', $myDentistId ?? 0))
            ->when(! $mine && $dentistId, fn ($q) => $q->where('dentist_id', $dentistId));

        $counts = [
            'upcoming' => (clone $base)->where('appointment_date', '>=', now()->startOfDay())->count(),
            'today' => (clone $base)->whereDate('appointment_date', today())->count(),
            'past' => (clone $base)->where('appointment_date', '<', now()->startOfDay())->count(),
            'completed' => (clone $base)->where('status', Appointment::STATUS_COMPLETED)->count(),
            'all' => (clone $base)->count(),
        ];

        $appointments = (clone $base)
            ->with(['patient', 'dentist'])
            ->when($view === 'upcoming', fn ($q) => $q->where('appointment_date', '>=', now()->startOfDay())->orderBy('appointment_date'))
            ->when($view === 'today', fn ($q) => $q->whereDate('appointment_date', today())->orderBy('appointment_date'))
            ->when($view === 'past', fn ($q) => $q->where('appointment_date', '<', now()->startOfDay())->orderByDesc('appointment_date'))
            ->when($view === 'completed', fn ($q) => $q->where('status', Appointment::STATUS_COMPLETED)->orderByDesc('appointment_date'))
            ->when($view === 'all', fn ($q) => $q->orderByDesc('appointment_date'))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('purpose_of_appointment', 'like', "%{$search}%")
                        ->orWhereHas('patient', fn ($p) => $p->where('patient_name', 'like', "%{$search}%"));
                });
            })
            ->paginate(10)
            ->withQueryString();

        return view('appointments.index', [
            'appointments' => $appointments,
            'view' => $view,
            'views' => self::VIEWS,
            'counts' => $counts,
            'dentists' => Dentist::orderBy('dentist_name')->pluck('dentist_name', 'dentist_id'),
            'dentistId' => $dentistId,
            'mine' => $mine,
            'myDentistId' => $myDentistId,
            'user' => $user,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        $appointment = new Appointment([
            'patient_id' => $request->integer('patient') ?: null,
            'dentist_id' => $user->isDentist() ? optional($user->dentist)->dentist_id : null,
        ]);

        return view('appointments.create', $this->formData($appointment));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $appointment = Appointment::create($data)->load(['patient', 'dentist']);

        ActivityLog::record("Booked an appointment for {$appointment->patient->patient_name} on {$appointment->appointment_date->format('M j, Y g:i A')}");

        // Back to the page the booking started from (e.g. a patient record), else the list.
        return redirect()
            ->to(BackLink::redirectTarget($request, route('appointments.index')))
            ->with('success', "Appointment booked for {$appointment->patient->patient_name} with {$appointment->dentist->dentist_name} on {$appointment->appointment_date->format('l, F j \a\t g:i A')}.");
    }

    public function show(Appointment $appointment): RedirectResponse
    {
        // Appointments are viewed on the list and on the patient record.
        return redirect()->route('patients.show', $appointment->patient_id);
    }

    public function edit(Request $request, Appointment $appointment): View
    {
        $this->authorizeChange($request, $appointment);

        return view('appointments.edit', $this->formData($appointment));
    }

    public function update(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->authorizeChange($request, $appointment);

        $appointment->update($this->validated($request, $appointment));
        $appointment->load('patient');

        ActivityLog::record("Updated the appointment of {$appointment->patient->patient_name} ({$appointment->appointment_date->format('M j, Y g:i A')})");

        return redirect()
            ->to(BackLink::redirectTarget($request, route('appointments.index')))
            ->with('success', "{$appointment->patient->patient_name}'s appointment was updated.");
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $this->allowRoles('admin');

        $label = ($appointment->patient->patient_name ?? 'Unknown patient').' on '.$appointment->appointment_date->format('M j, Y g:i A');
        $appointment->delete();

        ActivityLog::record("Deleted the appointment of {$label}");

        return back()->with('success', "The appointment of {$label} was deleted.");
    }

    /**
     * "Complete Visit": the appointment's dentist (or the admin) records that the patient was seen.
     * Everyone (admin, dentists, employees) then sees it as "Completed".
     */
    public function complete(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_unless($appointment->canBeCompletedBy($request->user()), 403, 'Only the appointment\'s dentist can complete this visit, on or after the appointment day.');

        $appointment->forceFill([
            'status' => Appointment::STATUS_COMPLETED,
            'completed_at' => now(),
        ])->save();

        $label = $this->label($appointment);
        ActivityLog::record("Completed the visit of {$label}");

        return back()->with('success', "Visit completed: {$label}.");
    }

    /**
     * "Reopen Visit": sets a completed visit back to scheduled (e.g. completed by mistake).
     */
    public function reopen(Request $request, Appointment $appointment): RedirectResponse
    {
        abort_unless($appointment->canBeCompletedBy($request->user()), 403);

        $appointment->forceFill([
            'status' => Appointment::STATUS_SCHEDULED,
            'completed_at' => null,
        ])->save();

        $label = $this->label($appointment);
        ActivityLog::record("Reopened the visit of {$label}");

        return back()->with('success', "Visit reopened: {$label}.");
    }

    /* ---------- Helpers ---------- */

    private function label(Appointment $appointment): string
    {
        return ($appointment->patient->patient_name ?? 'Unknown patient').' on '.$appointment->appointment_date->format('M j, Y g:i A');
    }

    /**
     * Admins and dentists may edit appointments; employees can only add them.
     */
    private function authorizeChange(Request $request, Appointment $appointment): void
    {
        $this->allowRoles('admin', 'dentist');
    }

    private function formData(Appointment $appointment): array
    {
        return [
            'appointment' => $appointment,
            'patients' => Patient::orderBy('patient_name')->pluck('patient_name', 'patient_id'),
            'dentists' => Dentist::orderBy('dentist_name')->get()
                ->mapWithKeys(fn ($d) => [$d->dentist_id => $d->dentist_name.' — '.$d->specialization]),
        ];
    }

    private function validated(Request $request, ?Appointment $appointment = null): array
    {
        $data = $request->validate([
            'patient_id' => ['required', Rule::exists('patients', 'patient_id')],
            'dentist_id' => ['required', Rule::exists('dentists', 'dentist_id')],
            'appointment_date' => array_filter([
                'required', 'date',
                // New bookings cannot be in the past; old ones can still be corrected.
                $appointment ? null : 'after_or_equal:'.now()->startOfDay()->toDateTimeString(),
            ]),
            'purpose_of_appointment' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'appointment_date.after_or_equal' => 'The appointment date cannot be in the past.',
        ], [
            'patient_id' => 'patient',
            'dentist_id' => 'dentist',
            'appointment_date' => 'date and time',
            'purpose_of_appointment' => 'purpose',
        ]);

        // Clinic hours: 8:00 AM to 6:00 PM.
        $when = Carbon::parse($data['appointment_date']);
        if ($when->hour < 8 || $when->hour >= 18) {
            throw ValidationException::withMessages(['appointment_date' => 'Please choose a time between 8:00 AM and 6:00 PM (clinic hours).']);
        }

        // No double booking for the same dentist.
        $clash = Appointment::with('patient')
            ->where('dentist_id', $data['dentist_id'])
            ->whereBetween('appointment_date', [
                $when->copy()->subMinutes(self::SLOT_MINUTES - 1),
                $when->copy()->addMinutes(self::SLOT_MINUTES - 1),
            ])
            ->when($appointment, fn ($q) => $q->where('appointment_id', '!=', $appointment->appointment_id))
            ->first();

        if ($clash) {
            throw ValidationException::withMessages([
                'appointment_date' => "This dentist already has an appointment at {$clash->appointment_date->format('g:i A')} ({$clash->patient->patient_name}). Please pick a time at least ".self::SLOT_MINUTES.' minutes apart.',
            ]);
        }

        $data['appointment_date'] = $when;

        return $data;
    }
}
