<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Stop the request with "403 Forbidden" unless the logged-in user has one of the roles.
     * Used for actions a role may not do inside a module it can open,
     * e.g. $this->allowRoles('admin', 'dentist') before editing a patient.
     */
    protected function allowRoles(string ...$roles): void
    {
        abort_unless(auth()->user()?->hasRole(...$roles), 403, 'You do not have permission to do this.');
    }
}
