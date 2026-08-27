<?php

use App\Models\AdmissionProgram;
use App\Models\Category;
use App\Models\Institution;
use App\Models\Post;
use App\Models\User;
use App\Models\WebsiteSetting;

beforeEach(function () {
    $this->seed();
});

test('super admin can access dashboard and all filament admin resources', function () {
    $superAdmin = User::where('email', 'admin@eduvista.test')->first();

    $this->actingAs($superAdmin);

    $routes = [
        '/admin',
        '/admin/institutions',
        '/admin/posts',
        '/admin/categories',
        '/admin/tags',
        '/admin/events',
        '/admin/academic-calendars',
        '/admin/gallery-albums',
        '/admin/documents',
        '/admin/admission-programs',
        '/admin/menus',
        '/admin/homepage-slides',
        '/admin/homepage-sections',
        '/admin/manage-website-settings',
        '/admin/users',
        '/admin/audit-logs',
    ];

    foreach ($routes as $route) {
        $response = $this->get($route);
        $response->assertStatus(200);
    }
});

test('content editor can access editorial resources but is forbidden from users and settings', function () {
    $editor = User::where('email', 'editor@eduvista.test')->first();

    $this->actingAs($editor);

    // Allowed
    $this->get('/admin')->assertStatus(200);
    $this->get('/admin/posts')->assertStatus(200);
    $this->get('/admin/gallery-albums')->assertStatus(200);
    $this->get('/admin/events')->assertStatus(200);
    $this->get('/admin/documents')->assertStatus(200);

    // Forbidden
    $this->get('/admin/users')->assertStatus(403);
    $this->get('/admin/manage-website-settings')->assertStatus(403);
    $this->get('/admin/audit-logs')->assertStatus(403);
});

test('admissions manager can access admission resources but is forbidden from settings', function () {
    $admissionMgr = User::where('email', 'admission@eduvista.test')->first();

    $this->actingAs($admissionMgr);

    // Allowed
    $this->get('/admin/admission-programs')->assertStatus(200);

    // Forbidden
    $this->get('/admin/manage-website-settings')->assertStatus(403);
    $this->get('/admin/users')->assertStatus(403);
});

test('super admin can access create pages for core resources', function () {
    $superAdmin = User::where('email', 'admin@eduvista.test')->first();

    $this->actingAs($superAdmin);

    $createRoutes = [
        '/admin/posts/create',
        '/admin/institutions/create',
        '/admin/admission-programs/create',
        '/admin/events/create',
        '/admin/gallery-albums/create',
        '/admin/documents/create',
    ];

    foreach ($createRoutes as $route) {
        $this->get($route)->assertStatus(200);
    }
});
