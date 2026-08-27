<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Define all permissions across modules
        $entities = [
            'institution',
            'post',
            'category',
            'tag',
            'gallery_album',
            'gallery_photo',
            'document',
            'academic_calendar',
            'event',
            'admission_program',
            'menu',
            'homepage_section',
            'homepage_slide',
            'website_setting',
            'user',
            'audit_log',
        ];

        $actions = [
            'view_any',
            'view',
            'create',
            'update',
            'delete',
            'restore',
            'force_delete',
        ];

        $allPermissions = [];
        foreach ($entities as $entity) {
            foreach ($actions as $action) {
                $permissionName = "{$action}_{$entity}";
                Permission::findOrCreate($permissionName, 'web');
                $allPermissions[] = $permissionName;
            }
        }

        // 2. Define Roles
        $superAdminRole = Role::findOrCreate('super_admin', 'web');
        $adminRole = Role::findOrCreate('admin', 'web');
        $editorRole = Role::findOrCreate('editor', 'web');
        $institutionManagerRole = Role::findOrCreate('institution_manager', 'web');
        $admissionsManagerRole = Role::findOrCreate('admissions_manager', 'web');

        // Super Admin gets all permissions
        $superAdminRole->syncPermissions($allPermissions);

        // Admin gets most permissions except force delete audit logs / system restricted
        $adminPermissions = array_filter($allPermissions, function ($perm) {
            return !in_array($perm, ['force_delete_audit_log', 'force_delete_user']);
        });
        $adminRole->syncPermissions($adminPermissions);

        // Editor permissions (Content, Media, Events)
        $editorEntities = ['post', 'category', 'tag', 'gallery_album', 'gallery_photo', 'document', 'event'];
        $editorPermissions = [];
        foreach ($editorEntities as $entity) {
            foreach (['view_any', 'view', 'create', 'update', 'delete'] as $act) {
                $editorPermissions[] = "{$act}_{$entity}";
            }
        }
        $editorRole->syncPermissions($editorPermissions);

        // Institution Manager permissions
        $institutionPermissions = [
            'view_any_institution',
            'view_institution',
            'update_institution',
            'view_any_post',
            'view_post',
            'create_post',
            'update_post',
            'view_any_event',
            'view_event',
            'create_event',
            'update_event',
        ];
        $institutionManagerRole->syncPermissions($institutionPermissions);

        // Admissions Manager permissions
        $admissionPermissions = [
            'view_any_admission_program',
            'view_admission_program',
            'create_admission_program',
            'update_admission_program',
            'delete_admission_program',
            'view_any_document',
            'view_document',
            'create_document',
            'update_document',
        ];
        $admissionsManagerRole->syncPermissions($admissionPermissions);

        // 3. Assign Super Admin Role to root admin
        $superAdmin = User::where('email', 'admin@eduvista.test')->first();
        if ($superAdmin) {
            $superAdmin->assignRole($superAdminRole);
        }

        // 4. Create sample staff users for each role
        $staffUsers = [
            [
                'name' => 'General Administrator',
                'email' => 'admin.staff@eduvista.test',
                'password' => Hash::make('Password123!'),
                'role' => $adminRole,
            ],
            [
                'name' => 'Content Editor',
                'email' => 'editor@eduvista.test',
                'password' => Hash::make('Password123!'),
                'role' => $editorRole,
            ],
            [
                'name' => 'Institution Manager',
                'email' => 'institution@eduvista.test',
                'password' => Hash::make('Password123!'),
                'role' => $institutionManagerRole,
            ],
            [
                'name' => 'Admissions Manager',
                'email' => 'admission@eduvista.test',
                'password' => Hash::make('Password123!'),
                'role' => $admissionsManagerRole,
            ],
        ];

        foreach ($staffUsers as $staff) {
            $user = User::updateOrCreate(
                ['email' => $staff['email']],
                [
                    'name' => $staff['name'],
                    'password' => $staff['password'],
                    'email_verified_at' => now(),
                ]
            );

            $user->syncRoles([$staff['role']]);
        }
    }
}
