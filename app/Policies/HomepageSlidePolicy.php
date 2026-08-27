<?php

namespace App\Policies;

use App\Models\HomepageSlide;
use App\Models\User;

class HomepageSlidePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_homepage_slide');
    }

    public function view(User $user, HomepageSlide $slide): bool
    {
        return $user->hasPermissionTo('view_homepage_slide');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_homepage_slide');
    }

    public function update(User $user, HomepageSlide $slide): bool
    {
        return $user->hasPermissionTo('update_homepage_slide');
    }

    public function delete(User $user, HomepageSlide $slide): bool
    {
        return $user->hasPermissionTo('delete_homepage_slide');
    }
}
