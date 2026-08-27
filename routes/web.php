<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AcademicCalendarController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - EduVista CMS Public Frontend
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// About / Profil Yayasan
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Unit Pendidikan (Institutions)
Route::get('/institutions', [InstitutionController::class, 'index'])->name('institutions.index');
Route::get('/institutions/{slug}', [InstitutionController::class, 'show'])->name('institutions.show');

// Posts (News, Articles, Announcements)
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/news', [PostController::class, 'news'])->name('posts.news');
Route::get('/articles', [PostController::class, 'articles'])->name('posts.articles');
Route::get('/announcements', [PostController::class, 'announcements'])->name('posts.announcements');
Route::get('/posts/{slug}', [PostController::class, 'show'])->name('posts.show');

// Events / Agenda
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

// Gallery / Galeri
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/{slug}', [GalleryController::class, 'show'])->name('gallery.show');

// Documents / Unduhan
Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/documents/{slug}/download', [DocumentController::class, 'download'])->name('documents.download');

// PMB / Admissions
Route::get('/admissions', [AdmissionController::class, 'index'])->name('admissions.index');
Route::get('/admissions/{slug}', [AdmissionController::class, 'show'])->name('admissions.show');

// Academic Calendar
Route::get('/academic-calendar', [AcademicCalendarController::class, 'index'])->name('academic-calendar.index');

// Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
