<?php

use App\Models\HomepageSection;
use App\Services\HomepageSectionRegistry;

beforeEach(function () {
    $this->seed();
});

test('section registry contains all core section definitions and metadata', function () {
    $types = HomepageSectionRegistry::getRegisteredTypes();

    expect($types)->toHaveKeys([
        'hero_slider',
        'institutions_grid',
        'featured_posts',
        'upcoming_events',
        'gallery_preview',
        'admissions_cta',
        'stats_bar',
    ]);

    expect($types['hero_slider']['name'])->toBe('Hero Banner Slider');
    expect($types['institutions_grid']['component'])->toBe('sections.institutions-grid');
});

test('homepage renders all active sections from registry', function () {
    $response = $this->get('/');
    $response->assertStatus(200);

    // Section 1: Hero
    $response->assertSee('Membangun Generasi');

    // Section 2: Institutions
    $response->assertSee('Pilihan Unit Pendidikan Kami');

    // Section 3: Featured Posts
    $response->assertSee('Kabar Terbaru & Prestasi');

    // Section 4: Upcoming Events
    $response->assertSee('Kegiatan & Acara Mendatang');

    // Section 6: Admissions CTA
    $response->assertSee('Daftar PMB Sekarang');
});

test('disabling a section hides it from public homepage', function () {
    $section = HomepageSection::where('key', 'institutions_grid')->first();
    expect($section)->not->toBeNull();

    $section->update([
        'is_enabled' => false,
        'title' => 'Custom Unseen Title XYZ',
    ]);

    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertDontSee('Custom Unseen Title XYZ');
});

test('reordering sections updates the rendering order on public homepage', function () {
    $hero = HomepageSection::where('key', 'hero_slider')->first();
    $institutions = HomepageSection::where('key', 'institutions_grid')->first();

    // Invert order: institutions first (sort_order = 1), hero second (sort_order = 10)
    $institutions->update(['sort_order' => 1]);
    $hero->update(['sort_order' => 10]);

    $response = $this->get('/');
    $response->assertStatus(200);

    $content = $response->getContent();
    $posInstitutions = strpos($content, 'Pilihan Unit Pendidikan Kami');
    $posHero = strpos($content, 'Membangun Generasi');

    expect($posInstitutions)->toBeLessThan($posHero);
});

test('custom section title and config overrides take effect on homepage', function () {
    $section = HomepageSection::where('key', 'featured_posts')->first();
    $section->update([
        'title' => 'Sorotan Khusus Berita Prestasi 2026',
        'config' => [
            'kicker' => 'Kategori Pilihan',
            'limit' => 2,
        ],
    ]);

    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('Sorotan Khusus Berita Prestasi 2026');
    $response->assertSee('Kategori Pilihan');
});
