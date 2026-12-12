<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Support\BackLink;
use App\Models\Dentist;
use App\Models\Patient;
use App\Models\TreatmentRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Treatment Records module (Admin + Dentist only; route group enforces this).
 *  Admin   -> add, edit, view, delete any record
 *  Dentist -> add, edit and view their OWN records only (records are saved under
 *             the dentist's own name). Other dentists' records are never shown.
 */
class TreatmentRecordController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->query('search'));
        $myDentistId = optional($user->dentist)->dentist_id;

        $records = TreatmentRecord::query()
            ->with(['patient', 'dentist'])
            ->visibleTo($user)
            ->when($request->filled('type'), fn ($q) => $q->where('treatment_type', $request->query('type')))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('treatment_type', 'like', "%{$search}%")
                        ->orWhere('treatment_details', 'like', "%{$search}%")
                        ->orWhereHas('patient', fn ($p) => $p->where('patient_name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('treatment_date')
            ->orderByDesc('record_id')
            ->paginate(10)
            ->withQueryString();

        return view('treatment-records.index', [
            'records' => $records,
            'myDentistId' => $myDentistId,
            'types' => TreatmentRecord::query()->visibleTo($user)->distinct()->orderBy('treatment_type')->pluck('treatment_type'),
            'user' => $user,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        $record = new TreatmentRecord([
            'patient_id' => $request->integer('patient') ?: null,
            'dentist_id' => $user->isDentist() ? optional($user->dentist)->dentist_id : null,
            'treatment_date' => today(),
        ]);

        return view('treatment-records.create', $this->formData($record, $user));
    }

    public function store(Request $request): RedirectResponse
    {
        $record = TreatmentRecord::create($this->validated($request))->load('patient');

        ActivityLog::record("Added a treatment record ({$record->treatment_type}) for {$record->patient->patient_name}");

        return redirect()
            ->route('patients.show', $record->patient_id)
            ->with('success', "{$record->treatment_type} was added to {$record->patient->patient_name}'s treatment records.");
    }

    public function show(TreatmentRecord $treatmentRecord): RedirectResponse
    {
        // Records are read on the list and on the patient record.
        return redirect()->route('patients.show', $treatmentRecord->patient_id);
    }

    public function edit(Request $request, TreatmentRecord $treatmentRecord): View
    {
        $this->authorizeChange($request, $treatmentRecord);

        return view('treatment-records.edit', $this->formData($treatmentRecord, $request->user()));
    }

    public function update(Request $request, TreatmentRecord $treatmentRecord): RedirectResponse
    {
        $this->authorizeChange($request, $treatmentRecord);

        $treatmentRecord->update($this->validated($request, $treatmentRecord));
        $treatmentRecord->load('patient');

        ActivityLog::record("Updated a treatment record ({$treatmentRecord->treatment_type}) of {$treatmentRecord->patient->patient_name}");

        return redirect()
            ->to(BackLink::redirectTarget($request, route('treatment-records.index')))
            ->with('success', 'The treatment record was updated.');
    }

    public function destroy(TreatmentRecord $treatmentRecord): RedirectResponse
    {
        $this->allowRoles('admin');

        $label = "{$treatmentRecord->treatment_type} of ".($treatmentRecord->patient->patient_name ?? 'unknown patient');
        $treatmentRecord->delete();

        ActivityLog::record("Deleted the treatment record {$label}");

        return back()->with('success', "The treatment record {$label} was deleted.");
    }

    /* ---------- Helpers ---------- */

    /**
     * Admins may change any record; a dentist only the records they made.
     */
    private function authorizeChange(Request $request, TreatmentRecord $record): void
    {
        $this->allowRoles('admin', 'dentist');

        abort_unless($record->isVisibleTo($request->user()), 403, 'You can only open the treatment records you made.');
    }

    private function formData(TreatmentRecord $record, $user): array
    {
        return [
            'record' => $record,
            'patients' => Patient::orderBy('patient_name')->pluck('patient_name', 'patient_id'),
            'dentists' => Dentist::orderBy('dentist_name')->pluck('dentist_name', 'dentist_id'),
            'types' => config('clinic.treatment_types', []),
            'lockDentist' => $user->isDentist(),
        ];
    }

    private function validated(Request $request, ?TreatmentRecord $record = null): array
    {
        $user = $request->user();

        // A dentist always records treatments under their own name.
        if ($user->isDentist()) {
            $request->merge(['dentist_id' => optional($user->dentist)->dentist_id]);
        }

        return $request->validate([
            'patient_id' => ['required', Rule::exists('patients', 'patient_id')],
            'dentist_id' => ['required', Rule::exists('dentists', 'dentist_id')],
            'treatment_type' => ['required', 'string', 'min:3', 'max:255'],
            'treatment_details' => ['required', 'string', 'min:5', 'max:2000'],
            'treatment_date' => ['required', 'date', 'before_or_equal:today'],
        ], [
            'treatment_date.before_or_equal' => 'The treatment date cannot be in the future.',
            'dentist_id.required' => 'Your account is not linked to a dentist record. Ask the clinic admin to update your account.',
        ], [
            'patient_id' => 'patient',
            'dentist_id' => 'dentist',
            'treatment_type' => 'treatment',
            'treatment_details' => 'details',
            'treatment_date' => 'date',
        ]);
    }
}
