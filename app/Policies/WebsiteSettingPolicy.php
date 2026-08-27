<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsiteSetting;

class WebsiteSettingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_website_setting');
    }

    public function view(User $user, WebsiteSetting $setting): bool
    {
        return $user->hasPermissionTo('view_website_setting');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_website_setting');
    }

    public function update(User $user, WebsiteSetting $setting): bool
    {
        return $user->hasPermissionTo('update_website_setting');
    }

    public function delete(User $user, WebsiteSetting $setting): bool
    {
        return $user->hasPermissionTo('delete_website_setting');
    }
}
