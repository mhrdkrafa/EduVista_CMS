<?php

namespace App\Policies;

use App\Models\AcademicCalendar;
use App\Models\User;

class AcademicCalendarPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_academic_calendar');
    }

    public function view(User $user, AcademicCalendar $calendar): bool
    {
        return $user->hasPermissionTo('view_academic_calendar');
    }

    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create_academic_calendar');
    }

    public function update(User $user, AcademicCalendar $calendar): bool
    {
        return $user->hasPermissionTo('update_academic_calendar');
    }

    public function delete(User $user, AcademicCalendar $calendar): bool
    {
        return $user->hasPermissionTo('delete_academic_calendar');
    }
}
