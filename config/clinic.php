<?php

/*
|--------------------------------------------------------------------------
| Clinic modules and role access
|--------------------------------------------------------------------------
|
| One place that lists every module, who may open it, and what each role
| may do there. The navigation menu and the dashboard read this list.
|
| A module's link appears automatically once its route exists, e.g. after
| adding Route::resource('patients', PatientController::class) the
| "patients.index" route exists and the link shows up.
|
| Roles: admin (top), dentist (mid), employee (low)
|
*/

return [

    /*
    | Portals: each role has its own login page (/admin/login, /dentist/login,
    | /employee/login) and its own portal name after logging in.
    | "signup" = whether people can register themselves through that portal.
    */
    'portals' => [
        'admin' => [
            'label' => 'Admin',
            'portal' => 'Admin Portal',
            'icon' => 'shield',
            'tagline' => 'Manage accounts, dentists and all clinic records.',
            'signup' => false,
        ],
        'dentist' => [
            'label' => 'Dentist',
            'portal' => 'Dentist Portal',
            'icon' => 'badge',
            'tagline' => 'Access your patients, appointments and treatment records.',
            'signup' => true,
        ],
        'employee' => [
            'label' => 'Employee',
            'portal' => 'Employee Portal',
            'icon' => 'users',
            'tagline' => 'Register patients and book appointments.',
            'signup' => true,
        ],
    ],

    // Shown as suggestions on the dentist sign-up form.
    'specializations' => [
        'General Dentistry',
        'Orthodontics',
        'Endodontics',
        'Periodontics',
        'Prosthodontics',
        'Pediatric Dentistry',
        'Oral and Maxillofacial Surgery',
        'Cosmetic Dentistry',
    ],

    // Shown as suggestions on the treatment record form (any other value can be typed).
    'treatment_types' => [
        'Consultation',
        'Oral Prophylaxis',
        'Composite Filling',
        'Tooth Extraction',
        'Root Canal Treatment',
        'Fluoride Application',
        'Pit and Fissure Sealant',
        'Dental Crown',
        'Dentures',
        'Braces Installation',
        'Braces Adjustment',
        'Teeth Whitening',
        'Dental X-ray',
    ],

    'modules' => [

        'patients' => [
            'label' => 'Patients',
            'route' => 'patients.index',
            'icon' => 'users',
            'access' => [
                'admin' => 'Add, edit, view and delete patients',
                'dentist' => 'Add, edit and view patients',
                'employee' => 'Add and view patients',
            ],
        ],

        'appointments' => [
            'label' => 'Appointments',
            'route' => 'appointments.index',
            'icon' => 'calendar',
            'access' => [
                'admin' => 'Add, edit, view and delete appointments',
                'dentist' => 'Add, edit and view appointments',
                'employee' => 'Add appointments and view the schedule',
            ],
        ],

        'treatments' => [
            'label' => 'Treatment Records',
            'route' => 'treatment-records.index',
            'icon' => 'clipboard',
            'access' => [
                'admin' => 'Add, edit, view and delete treatment records',
                'dentist' => 'Add, edit and view treatment records',
            ],
        ],

        'dentists' => [
            'label' => 'Dentists',
            'route' => 'dentists.index',
            'icon' => 'badge',
            'access' => [
                'admin' => 'Add, edit, view and delete dentists',
            ],
        ],

        'users' => [
            'label' => 'Users',
            'route' => 'users.index',
            'icon' => 'key',
            'access' => [
                'admin' => 'Manage user accounts and assign roles',
            ],
        ],

        'logs' => [
            'label' => 'Logs',
            'route' => 'logs.index',
            'icon' => 'list',
            'access' => [
                'admin' => 'View the activity log of all users',
            ],
        ],

    ],

];
