<?php

namespace App\Policies;

use App\Models\Institution;
use App\Models\User;

class InstitutionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_institution');
    }

    public function view(User $user, Institution $institution): bool
    {
        return $user->hasPermissionTo('view_institution');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_institution');
    }

    public function update(User $user, Institution $institution): bool
    {
        return $user->hasPermissionTo('update_institution');
    }

    public function delete(User $user, Institution $institution): bool
    {
        return $user->hasPermissionTo('delete_institution');
    }

    public function restore(User $user, Institution $institution): bool
    {
        return $user->hasPermissionTo('restore_institution');
    }

    public function forceDelete(User $user, Institution $institution): bool
    {
        return $user->hasPermissionTo('force_delete_institution');
    }
}
