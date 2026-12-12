<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Support\BackLink;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Patients module.
 *  Admin    -> add, edit, view, delete
 *  Dentist  -> add, edit, view
 *  Employee -> add, view
 * The route group already limits the module to these three roles;
 * edit / delete limits are checked here.
 */
class PatientController extends Controller
{
    public const GENDERS = ['Male', 'Female', 'Other'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $gender = $request->query('gender');

        $patients = Patient::query()
            ->withCount(['appointments', 'treatmentRecords'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('patient_name', 'like', "%{$search}%")
                        ->orWhere('contact_information', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->when(in_array($gender, self::GENDERS, true), fn ($q) => $q->where('gender', $gender))
            ->orderBy('patient_name')
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', [
            'patients' => $patients,
            'gender' => $gender,
            'genders' => self::GENDERS,
            'total' => Patient::count(),
        ]);
    }

    public function create(): View
    {
        return view('patients.create', ['patient' => new Patient(), 'genders' => self::GENDERS]);
    }

    public function store(Request $request): RedirectResponse
    {
        $patient = Patient::create($this->validated($request));

        ActivityLog::record("Added patient {$patient->patient_name}");

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', "{$patient->patient_name} was added to the patient records.");
    }

    /**
     * Patient record: details + appointment history + treatment records.
     */
    public function show(Request $request, Patient $patient): View
    {
        $user = $request->user();

        $appointments = $patient->appointments()
            ->with('dentist')
            ->orderByDesc('appointment_date')
            ->get();

        // Employees have no access to treatment records; a dentist sees only their own.
        $treatments = $user->hasRole('admin', 'dentist')
            ? $patient->treatmentRecords()->visibleTo($user)->with('dentist')->orderByDesc('treatment_date')->get()
            : null;

        return view('patients.show', compact('patient', 'appointments', 'treatments', 'user'));
    }

    public function edit(Patient $patient): View
    {
        $this->allowRoles('admin', 'dentist');

        return view('patients.edit', ['patient' => $patient, 'genders' => self::GENDERS]);
    }

    public function update(Request $request, Patient $patient): RedirectResponse
    {
        $this->allowRoles('admin', 'dentist');

        $patient->update($this->validated($request));

        ActivityLog::record("Updated patient {$patient->patient_name}");

        return redirect()
            ->to(BackLink::redirectTarget($request, route('patients.show', $patient)))
            ->with('success', "{$patient->patient_name}'s details were updated.");
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        $this->allowRoles('admin');

        // Keep clinical history safe: a patient with records cannot be deleted.
        $linked = $patient->appointments()->count() + $patient->treatmentRecords()->count();
        if ($linked > 0) {
            return back()->with('error', "{$patient->patient_name} has {$linked} appointment/treatment record(s) and cannot be deleted. Delete those records first.");
        }

        $name = $patient->patient_name;
        $patient->delete();

        ActivityLog::record("Deleted patient {$name}");

        return redirect()->route('patients.index')->with('success', "{$name} was removed from the patient records.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'patient_name' => ['required', 'string', 'min:2', 'max:255', 'regex:/^[\pL\s.\'-]+$/u'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today', 'after:1900-01-01'],
            'gender' => ['required', Rule::in(self::GENDERS)],
            'contact_information' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'patient_name.regex' => 'The name may only contain letters, spaces, periods, apostrophes and hyphens.',
            'date_of_birth.before_or_equal' => 'The date of birth cannot be in the future.',
            'contact_information.regex' => 'Please enter a valid contact number (e.g. 0917 123 4567).',
        ], [
            'patient_name' => 'full name',
            'contact_information' => 'contact number',
        ]);
    }
}
