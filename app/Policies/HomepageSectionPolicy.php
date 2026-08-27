<?php

namespace App\Policies;

use App\Models\HomepageSection;
use App\Models\User;

class HomepageSectionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_homepage_section');
    }

    public function view(User $user, HomepageSection $section): bool
    {
        return $user->hasPermissionTo('view_homepage_section');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_homepage_section');
    }

    public function update(User $user, HomepageSection $section): bool
    {
        return $user->hasPermissionTo('update_homepage_section');
    }

    public function delete(User $user, HomepageSection $section): bool
    {
        return $user->hasPermissionTo('delete_homepage_section');
    }
}
