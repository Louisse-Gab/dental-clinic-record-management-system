<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Support\BackLink;
use App\Models\Dentist;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Admin Portal: user accounts.
 *  - list + search + filter by status
 *  - approve / reject sign-ups
 *  - add, edit and delete accounts (including other admins)
 *
 * Safety rules:
 *  - an admin cannot delete, demote or deactivate their own account
 *  - there must always be at least one active admin
 */
class UserController extends Controller
{
    /* =====================================================================
     | List
     * ===================================================================== */

    public function index(Request $request): View
    {
        $status = $request->query('status', User::STATUS_PENDING);
        if (! in_array($status, ['pending', 'active', 'rejected', 'all'], true)) {
            $status = User::STATUS_PENDING;
        }

        $search = trim((string) $request->query('search'));

        $users = User::query()
            ->with('dentist')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("case when status = 'pending' then 0 else 1 end")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = User::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('users.index', compact('users', 'status', 'counts', 'search'));
    }

    /* =====================================================================
     | Add
     * ===================================================================== */

    public function create(): View
    {
        return view('users.create', ['account' => new User(['role' => User::ROLE_EMPLOYEE])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'username' => strtolower($data['username']),
                'email' => strtolower($data['email']),
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
                'status' => User::STATUS_ACTIVE, // created by the admin = already approved
                'email_verified_at' => now(),
            ]);

            $this->syncDentistRecord($user, $data);

            return $user;
        });

        ActivityLog::record("Created a {$user->roleLabel()} account for {$user->name}");

        return redirect()
            ->route('users.index', ['status' => 'active'])
            ->with('success', "{$user->roleLabel()} account for {$user->name} was created. They can log in to the {$user->portalName()} now.");
    }

    /* =====================================================================
     | Edit
     * ===================================================================== */

    public function edit(User $user): View
    {
        return view('users.edit', ['account' => $user->load('dentist')]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);

        // Protect against locking the clinic out of the Admin Portal.
        if ($user->isAdmin() && $data['role'] !== User::ROLE_ADMIN) {
            if ($user->is($request->user())) {
                return back()->withInput()->withErrors(['role' => 'You cannot change your own role.']);
            }
            if ($this->activeAdminCount() <= 1) {
                return back()->withInput()->withErrors(['role' => 'There must always be at least one admin.']);
            }
        }

        DB::transaction(function () use ($user, $data) {
            $user->fill([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'username' => strtolower($data['username']),
                'email' => strtolower($data['email']),
                'role' => $data['role'],
            ]);

            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            $user->save();

            $this->syncDentistRecord($user, $data);
        });

        ActivityLog::record("Updated the account of {$user->name}");

        return redirect()
            ->to(BackLink::redirectTarget($request, route('users.index', ['status' => $user->status])))
            ->with('success', "{$user->name}'s account was updated.");
    }

    /* =====================================================================
     | Delete
     * ===================================================================== */

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->isAdmin() && $user->isActive() && $this->activeAdminCount() <= 1) {
            return back()->with('error', 'There must always be at least one admin.');
        }

        $name = $user->name;
        $role = $user->roleLabel();

        // Their dentist record, appointments and treatment records are kept;
        // the dentist record is simply no longer linked to a login.
        $user->delete();

        ActivityLog::record("Deleted the {$role} account of {$name}");

        return back()->with('success', "{$name}'s account was deleted.");
    }

    /* =====================================================================
     | Approve / reject sign-ups
     * ===================================================================== */

    public function approve(Request $request, User $user): RedirectResponse
    {
        if ($user->isActive()) {
            return back()->with('error', "{$user->name}'s account is already active.");
        }

        DB::transaction(function () use ($user) {
            $user->forceFill(['status' => User::STATUS_ACTIVE])->save();

            $details = $user->registration_details ?? [];
            $this->syncDentistRecord($user, $details);
        });

        ActivityLog::record("Approved the {$user->roleLabel()} account of {$user->name}");

        $extra = $user->isDentist() ? ' Their dentist record was created.' : '';

        return back()->with('success', "{$user->name} can now log in to the {$user->portalName()}.{$extra}");
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user()) || $user->isAdmin()) {
            return back()->with('error', 'Admin accounts cannot be rejected.');
        }

        $user->forceFill(['status' => User::STATUS_REJECTED])->save();

        ActivityLog::record("Rejected the {$user->roleLabel()} account of {$user->name}");

        return back()->with('success', "{$user->name}'s registration was rejected.");
    }

    /* =====================================================================
     | Helpers
     * ===================================================================== */

    /**
     * Server-side validation for the add / edit form.
     */
    private function validated(Request $request, ?User $user = null): array
    {
        $isDentist = $request->input('role') === User::ROLE_DENTIST;
        $namePattern = 'regex:/^[\pL\s.\'-]+$/u';

        return $request->validate([
            'first_name' => ['required', 'string', 'min:2', 'max:100', $namePattern],
            'last_name' => ['required', 'string', 'min:2', 'max:100', $namePattern],
            'username' => ['required', 'string', 'min:4', 'max:50', 'regex:/^[a-z0-9._-]+(@[a-z0-9_-]+)?$/i', Rule::unique('users', 'username')->ignore($user?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'specialization' => [Rule::requiredIf($isDentist), 'nullable', 'string', 'min:3', 'max:100'],
            'contact_information' => [Rule::requiredIf($isDentist), 'nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::defaults()],
        ], [
            'first_name.regex' => 'The first name may only contain letters, spaces, periods, apostrophes and hyphens.',
            'last_name.regex' => 'The last name may only contain letters, spaces, periods, apostrophes and hyphens.',
            'username.regex' => 'The username may only contain letters, numbers, dots, dashes, underscores and one @ (e.g. louisse@dentist).',
            'username.unique' => 'That username is already taken.',
            'email.unique' => 'An account with this email already exists.',
            'specialization.required' => 'Please enter the dentist\'s specialization.',
            'contact_information.required' => 'Please enter the dentist\'s contact number.',
            'contact_information.regex' => 'Please enter a valid contact number (e.g. 0917 123 4567).',
            'password.confirmed' => 'The passwords do not match.',
        ], [
            'contact_information' => 'contact number',
        ]);
    }

    /**
     * Dentist accounts need a matching row in the Dentist table.
     * Creates it if missing, otherwise keeps its details up to date.
     */
    private function syncDentistRecord(User $user, array $data): void
    {
        if (! $user->isDentist()) {
            return;
        }

        $values = array_filter([
            'dentist_name' => 'Dr. '.$user->name,
            'specialization' => $data['specialization'] ?? null,
            'contact_information' => $data['contact_information'] ?? null,
        ], fn ($v) => $v !== null && $v !== '');

        $dentist = $user->dentist()->first();

        if ($dentist) {
            $dentist->update($values);
        } else {
            Dentist::create($values + [
                'user_id' => $user->id,
                'specialization' => 'General Dentistry',
            ]);
        }
    }

    private function activeAdminCount(): int
    {
        return User::where('role', User::ROLE_ADMIN)->where('status', User::STATUS_ACTIVE)->count();
    }
}
