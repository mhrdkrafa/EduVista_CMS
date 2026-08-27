<?php

namespace App\Policies;

use App\Models\AuditLog;
use App\Models\User;

class AuditLogPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view_any_audit_log');
    }

    public function view(User $user, AuditLog $log): bool
    {
        return $user->hasPermissionTo('view_audit_log');
    }

    public function create(User $user): bool
    {
        return false; // Audit logs are created automatically by the system
    }

    public function update(User $user, AuditLog $log): bool
    {
        return false; // Audit logs are immutable
    }

    public function delete(User $user, AuditLog $log): bool
    {
        return $user->hasPermissionTo('delete_audit_log');
    }
}
