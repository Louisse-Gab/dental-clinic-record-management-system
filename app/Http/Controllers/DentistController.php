<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Support\BackLink;
use App\Models\Dentist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Dentists module (Admin only; route group enforces this).
 *
 * A dentist record can exist with or without a login account:
 *  - Dentist accounts made in Users (or approved sign-ups) get a linked record automatically.
 *  - Records added here have no login; to give one a login, create a Dentist account in Users.
 * For linked records the name follows the account, so it is edited in Users.
 */
class DentistController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $dentists = Dentist::query()
            ->with('user')
            ->withCount([
                'appointments',
                'treatmentRecords',
                'appointments as upcoming_count' => fn ($q) => $q->where('appointment_date', '>=', now()->startOfDay()),
            ])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('dentist_name', 'like', "%{$search}%")
                        ->orWhere('specialization', 'like', "%{$search}%")
                        ->orWhere('contact_information', 'like', "%{$search}%");
                });
            })
            ->orderBy('dentist_name')
            ->paginate(10)
            ->withQueryString();

        return view('dentists.index', compact('dentists'));
    }

    public function create(): View
    {
        return view('dentists.create', ['dentist' => new Dentist()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['photo_path'] = $this->storePhoto($request);

        $dentist = Dentist::create($data);

        ActivityLog::record("Added dentist {$dentist->dentist_name}");

        return redirect()->route('dentists.index')->with('success', "{$dentist->dentist_name} was added to the dentists list.");
    }

    public function show(Dentist $dentist): RedirectResponse
    {
        return redirect()->route('dentists.edit', $dentist);
    }

    public function edit(Dentist $dentist): View
    {
        return view('dentists.edit', ['dentist' => $dentist->load('user')]);
    }

    public function update(Request $request, Dentist $dentist): RedirectResponse
    {
        $data = $this->validated($request, $dentist);

        // The name of a linked dentist follows their account (edited in Users).
        if ($dentist->user_id) {
            unset($data['dentist_name']);
        }

        // New photo replaces the old one; "Remove photo" deletes it.
        if ($request->hasFile('photo')) {
            $dentist->deletePhotoFile();
            $data['photo_path'] = $this->storePhoto($request);
        } elseif ($request->boolean('remove_photo')) {
            $dentist->deletePhotoFile();
            $data['photo_path'] = null;
        }

        $dentist->update($data);

        ActivityLog::record("Updated dentist {$dentist->dentist_name}");

        return redirect()
            ->to(BackLink::redirectTarget($request, route('dentists.index')))
            ->with('success', "{$dentist->dentist_name}'s details were updated.");
    }

    public function destroy(Dentist $dentist): RedirectResponse
    {
        $linked = $dentist->appointments()->count() + $dentist->treatmentRecords()->count();
        if ($linked > 0) {
            return back()->with('error', "{$dentist->dentist_name} has {$linked} appointment/treatment record(s) and cannot be deleted.");
        }

        if ($dentist->user_id) {
            return back()->with('error', "{$dentist->dentist_name} has a login account. Delete or change the account in Users instead.");
        }

        $name = $dentist->dentist_name;
        $dentist->deletePhotoFile();
        $dentist->delete();

        ActivityLog::record("Deleted dentist {$name}");

        return redirect()->route('dentists.index')->with('success', "{$name} was removed from the dentists list.");
    }

    private function validated(Request $request, ?Dentist $dentist = null): array
    {
        $nameRequired = ! $dentist?->user_id;

        $data = $request->validate([
            'dentist_name' => [$nameRequired ? 'required' : 'nullable', 'string', 'min:3', 'max:255', 'regex:/^[\pL\s.\'-]+$/u'],
            'specialization' => ['required', 'string', 'min:3', 'max:100'],
            'contact_information' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            // Real images only (checked by content, not just the file name), max 2 MB.
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=80,min_height=80,max_width=4000,max_height=4000'],
            'remove_photo' => ['nullable', 'boolean'],
        ], [
            'dentist_name.regex' => 'The name may only contain letters, spaces, periods, apostrophes and hyphens.',
            'contact_information.regex' => 'Please enter a valid contact number (e.g. 0917 123 4567).',
            'photo.image' => 'The photo must be a picture (JPG, PNG or WEBP).',
            'photo.mimes' => 'The photo must be a JPG, PNG or WEBP file.',
            'photo.max' => 'The photo must be 2 MB or smaller.',
            'photo.dimensions' => 'The photo must be between 80×80 and 4000×4000 pixels.',
        ], [
            'dentist_name' => 'name',
            'contact_information' => 'contact number',
        ]);

        // The picture is saved separately (see storePhoto).
        unset($data['photo'], $data['remove_photo']);

        return $data;
    }

    /**
     * Save an uploaded photo under public/uploads/dentists with a random file name.
     */
    private function storePhoto(Request $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        return $request->file('photo')->store(Dentist::PHOTO_FOLDER, Dentist::PHOTO_DISK) ?: null;
    }
}
