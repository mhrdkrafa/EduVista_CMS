<?php

use App\Models\AcademicCalendar;
use App\Models\AdmissionFee;
use App\Models\AdmissionProgram;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Document;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\HomepageSection;
use App\Models\HomepageSlide;
use App\Models\Institution;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Models\WebsiteSetting;

beforeEach(function () {
    $this->seed();
});

test('institutions have proper relationships and active scope', function () {
    $institution = Institution::first();
    expect($institution)->not->toBeNull();
    expect($institution->socialLinks)->not->toBeEmpty();
    expect(Institution::active()->count())->toBeGreaterThan(0);
});

test('posts have proper relations, tags, and published scope', function () {
    $post = Post::where('status', 'published')->first();
    expect($post)->not->toBeNull();
    expect($post->author)->toBeInstanceOf(User::class);
    expect($post->category)->toBeInstanceOf(Category::class);
    expect($post->isPubliclyAccessible())->toBeTrue();
    expect(Post::published()->count())->toBeGreaterThan(0);
    expect(Post::featured()->count())->toBeGreaterThan(0);
});

test('gallery albums and photos relationship works', function () {
    $album = GalleryAlbum::first();
    expect($album)->not->toBeNull();
    expect($album->photos)->not->toBeEmpty();
    expect($album->photos->first()->album_id)->toEqual($album->id);
});

test('documents have public scope and formatted size attribute', function () {
    $doc = Document::first();
    expect($doc)->not->toBeNull();
    expect($doc->formatted_size)->toBeString();
    expect(Document::public()->count())->toBeGreaterThan(0);
});

test('academic calendars and events have proper scopes', function () {
    expect(AcademicCalendar::active()->count())->toBeGreaterThan(0);
    expect(Event::published()->count())->toBeGreaterThan(0);
});

test('admission program has relations and isOpen logic', function () {
    $program = AdmissionProgram::first();
    expect($program)->not->toBeNull();
    expect($program->institutions)->not->toBeEmpty();
    expect($program->requirements)->not->toBeEmpty();
    expect($program->steps)->not->toBeEmpty();
    expect($program->fees)->not->toBeEmpty();
    expect($program->faqs)->not->toBeEmpty();
    expect($program->isOpen())->toBeTrue();

    $fee = $program->fees->first();
    expect($fee->formatted_amount)->toContain('Rp');
});

test('menus and menu items hierarchy works', function () {
    $menu = Menu::where('location', 'primary')->first();
    expect($menu)->not->toBeNull();
    expect($menu->items)->not->toBeEmpty();
    expect($menu->items->first()->destination_url)->toBeString();
});

test('homepage sections and slides work with config casting', function () {
    $section = HomepageSection::where('key', 'hero_slider')->first();
    expect($section)->not->toBeNull();
    expect($section->config)->toBeArray();
    expect(HomepageSlide::active()->count())->toBeGreaterThan(0);
});

test('website settings get and set helpers work with caching', function () {
    expect(WebsiteSetting::get('org_name'))->toEqual('Yayasan Pendidikan EduVista Nusantara');

    WebsiteSetting::set('test_dynamic_key', 'Dynamic Value', 'system');
    expect(WebsiteSetting::get('test_dynamic_key'))->toEqual('Dynamic Value');
});

test('audit log can record activity', function () {
    $user = User::first();
    expect($user)->not->toBeNull();
    $log = AuditLog::record('test_action', $user, ['old' => 1], ['new' => 2]);

    expect($log->action)->toEqual('test_action');
    expect($log->subject_id)->toEqual($user->id);
    expect($log->old_values)->toEqual(['old' => 1]);
});
