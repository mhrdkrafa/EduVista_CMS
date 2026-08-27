<?php

use App\Models\AdmissionProgram;
use App\Models\Category;
use App\Models\Document;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\Institution;
use App\Models\Menu;
use App\Models\Post;
use App\Models\User;
use App\Models\WebsiteSetting;
use Filament\Panel;
use Illuminate\Support\Facades\Gate;

beforeEach(function () {
    $this->seed();
});

test('super admin has unrestricted gate access to all models and policies', function () {
    $superAdmin = User::where('email', 'admin@eduvista.test')->first();
    expect($superAdmin)->not->toBeNull();
    expect($superAdmin->isSuperAdmin())->toBeTrue();

    $post = Post::first();
    $setting = WebsiteSetting::first();
    $inst = Institution::first();

    expect(Gate::forUser($superAdmin)->allows('viewAny', Post::class))->toBeTrue();
    expect(Gate::forUser($superAdmin)->allows('create', Post::class))->toBeTrue();
    expect(Gate::forUser($superAdmin)->allows('update', $post))->toBeTrue();
    expect(Gate::forUser($superAdmin)->allows('delete', $post))->toBeTrue();
    expect(Gate::forUser($superAdmin)->allows('update', $setting))->toBeTrue();
    expect(Gate::forUser($superAdmin)->allows('delete', $inst))->toBeTrue();
});

test('content editor can manage editorial content but cannot access settings or users', function () {
    $editor = User::where('email', 'editor@eduvista.test')->first();
    expect($editor)->not->toBeNull();
    expect($editor->hasRole('editor'))->toBeTrue();

    $post = Post::first();
    $category = Category::first();
    $album = GalleryAlbum::first();
    $doc = Document::first();
    $setting = WebsiteSetting::first();
    $targetUser = User::first();

    // Editor CAN manage editorial content
    expect(Gate::forUser($editor)->allows('viewAny', Post::class))->toBeTrue();
    expect(Gate::forUser($editor)->allows('create', Post::class))->toBeTrue();
    expect(Gate::forUser($editor)->allows('update', $post))->toBeTrue();
    expect(Gate::forUser($editor)->allows('create', Category::class))->toBeTrue();
    expect(Gate::forUser($editor)->allows('create', GalleryAlbum::class))->toBeTrue();
    expect(Gate::forUser($editor)->allows('create', Document::class))->toBeTrue();

    // Editor CANNOT manage system settings, users, menus, or admissions
    expect(Gate::forUser($editor)->allows('update', $setting))->toBeFalse();
    expect(Gate::forUser($editor)->allows('viewAny', User::class))->toBeFalse();
    expect(Gate::forUser($editor)->allows('delete', $targetUser))->toBeFalse();
    expect(Gate::forUser($editor)->allows('create', Menu::class))->toBeFalse();
    expect(Gate::forUser($editor)->allows('create', AdmissionProgram::class))->toBeFalse();
});

test('institution manager can update institution but cannot delete institution or manage settings', function () {
    $instManager = User::where('email', 'institution@eduvista.test')->first();
    expect($instManager)->not->toBeNull();

    $inst = Institution::first();
    $setting = WebsiteSetting::first();

    expect(Gate::forUser($instManager)->allows('viewAny', Institution::class))->toBeTrue();
    expect(Gate::forUser($instManager)->allows('update', $inst))->toBeTrue();
    expect(Gate::forUser($instManager)->allows('delete', $inst))->toBeFalse();
    expect(Gate::forUser($instManager)->allows('update', $setting))->toBeFalse();
});

test('admissions manager can manage admissions but cannot edit settings or posts', function () {
    $admissionMgr = User::where('email', 'admission@eduvista.test')->first();
    expect($admissionMgr)->not->toBeNull();

    $admProgram = AdmissionProgram::first();
    $post = Post::first();
    $setting = WebsiteSetting::first();

    expect(Gate::forUser($admissionMgr)->allows('viewAny', AdmissionProgram::class))->toBeTrue();
    expect(Gate::forUser($admissionMgr)->allows('create', AdmissionProgram::class))->toBeTrue();
    expect(Gate::forUser($admissionMgr)->allows('update', $admProgram))->toBeTrue();
    expect(Gate::forUser($admissionMgr)->allows('delete', $admProgram))->toBeTrue();

    expect(Gate::forUser($admissionMgr)->allows('create', Post::class))->toBeFalse();
    expect(Gate::forUser($admissionMgr)->allows('update', $setting))->toBeFalse();
});

test('unassigned regular user cannot access admin panel or perform protected actions', function () {
    $regularUser = User::factory()->create();
    expect($regularUser->roles)->toBeEmpty();

    $panel = Panel::make()->id('admin');
    expect($regularUser->canAccessPanel($panel))->toBeFalse();

    $post = Post::first();
    expect(Gate::forUser($regularUser)->allows('viewAny', Post::class))->toBeFalse();
    expect(Gate::forUser($regularUser)->allows('create', Post::class))->toBeFalse();
    expect(Gate::forUser($regularUser)->allows('update', $post))->toBeFalse();
    expect(Gate::forUser($regularUser)->allows('delete', $post))->toBeFalse();
});
