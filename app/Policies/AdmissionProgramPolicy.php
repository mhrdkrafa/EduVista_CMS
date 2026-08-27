<?php

namespace App\Policies;

use App\Models\AdmissionProgram;
use App\Models\User;

class AdmissionProgramPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_admission_program');
    }

    public function view(User $user, AdmissionProgram $program): bool
    {
        return $user->hasPermissionTo('view_admission_program');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_admission_program');
    }

    public function update(User $user, AdmissionProgram $program): bool
    {
        return $user->hasPermissionTo('update_admission_program');
    }

    public function delete(User $user, AdmissionProgram $program): bool
    {
        return $user->hasPermissionTo('delete_admission_program');
    }
}
