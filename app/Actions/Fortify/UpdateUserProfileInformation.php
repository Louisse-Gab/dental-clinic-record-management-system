<?php

namespace App\Actions\Fortify;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

class UpdateUserProfileInformation implements UpdatesUserProfileInformation
{
    /**
     * Validate and update the given user's profile information.
     *
     * @param  array<string, mixed>  $input
     */
    public function update(User $user, array $input): void
    {
        $namePattern = 'regex:/^[\pL\s.\'-]+$/u';

        Validator::make($input, [
            'first_name' => ['required', 'string', 'min:2', 'max:100', $namePattern],
            'last_name' => ['required', 'string', 'min:2', 'max:100', $namePattern],
            'username' => ['required', 'string', 'min:4', 'max:50', 'regex:/^[a-z0-9._-]+(@[a-z0-9_-]+)?$/i', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'photo' => ['nullable', 'mimes:jpg,jpeg,png', 'max:1024'],
        ], [
            'first_name.regex' => 'The first name may only contain letters, spaces, periods, apostrophes and hyphens.',
            'last_name.regex' => 'The last name may only contain letters, spaces, periods, apostrophes and hyphens.',
            'username.regex' => 'The username may only contain letters, numbers, dots, dashes, underscores and one @ (e.g. louisse@dentist).',
            'username.unique' => 'That username is already taken.',
        ])->validateWithBag('updateProfileInformation');

        if (isset($input['photo'])) {
            $user->updateProfilePhoto($input['photo']);
        }

        $data = [
            'first_name' => trim($input['first_name']),
            'last_name' => trim($input['last_name']),
            'username' => strtolower(trim($input['username'])),
            'email' => strtolower(trim($input['email'])),
        ];

        if ($data['email'] !== $user->email && $user instanceof MustVerifyEmail) {
            $user->forceFill($data + ['email_verified_at' => null])->save();
            $user->sendEmailVerificationNotification();
        } else {
            $user->forceFill($data)->save();
        }

        ActivityLog::record('Updated own profile information', $user->id);
    }
}
