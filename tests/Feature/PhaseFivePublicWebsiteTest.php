<?php

use App\Models\AcademicCalendar;
use App\Models\AdmissionProgram;
use App\Models\Document;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\Institution;
use App\Models\Post;

beforeEach(function () {
    $this->seed();
});

test('public homepage renders successfully with cms data', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('EduVista');
});

test('about page renders vision mission and stats', function () {
    $response = $this->get('/about');
    $response->assertStatus(200);
    $response->assertSee('Visi Lembaga');
    $response->assertSee('Misi Lembaga');
});

test('institution listing and detail pages render properly', function () {
    $this->get('/institutions')->assertStatus(200);

    $institution = Institution::first();
    expect($institution)->not->toBeNull();

    $response = $this->get('/institutions/' . $institution->slug);
    $response->assertStatus(200);
    $response->assertSee($institution->name);
});

test('news, articles, announcements, and post detail pages render properly', function () {
    $this->get('/news')->assertStatus(200);
    $this->get('/articles')->assertStatus(200);
    $this->get('/announcements')->assertStatus(200);

    $post = Post::published()->first();
    expect($post)->not->toBeNull();

    $response = $this->get('/posts/' . $post->slug);
    $response->assertStatus(200);
    $response->assertSee($post->title);
});

test('events listing and detail page render properly', function () {
    $this->get('/events')->assertStatus(200);

    $event = Event::published()->first();
    expect($event)->not->toBeNull();

    $response = $this->get('/events/' . $event->slug);
    $response->assertStatus(200);
    $response->assertSee($event->title);
});

test('gallery listing and album detail page render properly', function () {
    $this->get('/gallery')->assertStatus(200);

    $album = GalleryAlbum::published()->first();
    expect($album)->not->toBeNull();

    $response = $this->get('/gallery/' . $album->slug);
    $response->assertStatus(200);
    $response->assertSee($album->title);
});

test('documents listing and download counter work', function () {
    $this->get('/documents')->assertStatus(200);

    $doc = Document::public()->first();
    expect($doc)->not->toBeNull();

    $initialDownloads = $doc->download_count;

    $downloadResponse = $this->get('/documents/' . $doc->slug . '/download');
    $downloadResponse->assertStatus(200);

    $doc->refresh();
    expect($doc->download_count)->toEqual($initialDownloads + 1);
});

test('admissions listing and detail page render properly', function () {
    $this->get('/admissions')->assertStatus(200);

    $program = AdmissionProgram::first();
    expect($program)->not->toBeNull();

    $response = $this->get('/admissions/' . $program->slug);
    $response->assertStatus(200);
    $response->assertSee($program->title);
});

test('academic calendar and contact pages render successfully', function () {
    $this->get('/academic-calendar')->assertStatus(200);
    $this->get('/contact')->assertStatus(200);
});

test('non existent post or institution returns 404', function () {
    $this->get('/posts/non-existent-slug-xyz')->assertStatus(404);
    $this->get('/institutions/non-existent-unit-xyz')->assertStatus(404);
});
