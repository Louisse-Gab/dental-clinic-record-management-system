<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * - The role comes from the portal used to sign up (dentist or employee).
     *   Admin accounts can never be created through sign-up.
     * - The account starts as "pending" until an admin approves it.
     * - The username is generated from the first and last name.
     * - Dentists also give their specialization and contact number; these are
     *   kept until approval, when their Dentist record is created.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $signupPortals = collect(config('clinic.portals'))->filter(fn ($p) => $p['signup'])->keys()->all();
        $isDentist = ($input['portal'] ?? null) === User::ROLE_DENTIST;
        $namePattern = 'regex:/^[\pL\s.\'-]+$/u';

        Validator::make($input, [
            'portal' => ['required', Rule::in($signupPortals)],
            'first_name' => ['required', 'string', 'min:2', 'max:100', $namePattern],
            'last_name' => ['required', 'string', 'min:2', 'max:100', $namePattern],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'specialization' => [Rule::requiredIf($isDentist), 'nullable', 'string', 'min:3', 'max:100'],
            'contact_information' => [Rule::requiredIf($isDentist), 'nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'password' => $this->passwordRules(),
        ], [
            'portal.*' => 'Please sign up through the Dentist or Employee portal.',
            'first_name.regex' => 'The first name may only contain letters, spaces, periods, apostrophes and hyphens.',
            'last_name.regex' => 'The last name may only contain letters, spaces, periods, apostrophes and hyphens.',
            'email.unique' => 'An account with this email already exists.',
            'specialization.required' => 'Please enter your specialization.',
            'contact_information.required' => 'Please enter your contact number.',
            'contact_information.regex' => 'Please enter a valid contact number (e.g. 0917 123 4567).',
            'password.confirmed' => 'The passwords do not match.',
        ], [
            'contact_information' => 'contact number',
        ])->validate();

        $firstName = trim($input['first_name']);
        $lastName = trim($input['last_name']);

        return User::create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'username' => User::generateUsername($firstName, $lastName, null, $input['portal']),
            'email' => strtolower(trim($input['email'])),
            'password' => Hash::make($input['password']),
            'role' => $input['portal'],
            'status' => User::STATUS_PENDING,
            'registration_details' => $isDentist ? [
                'specialization' => trim($input['specialization']),
                'contact_information' => trim($input['contact_information']),
            ] : null,
        ]);
    }
}
