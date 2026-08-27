<?php

namespace Database\Seeders;

use App\Models\HomepageSection;
use App\Models\HomepageSlide;
use Illuminate\Database\Seeder;

class HomepageSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Homepage Sections Configuration
        $sections = [
            [
                'key' => 'hero_slider',
                'title' => 'Hero Banner Slider',
                'type' => 'hero',
                'config' => ['autoplay' => true, 'interval_ms' => 5000],
                'is_enabled' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'org_intro',
                'title' => 'Sekilas Yayasan & Visi Misi',
                'type' => 'intro',
                'config' => ['show_stats' => true],
                'is_enabled' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'institutions_grid',
                'title' => 'Unit Pendidikan Kami',
                'type' => 'institutions',
                'config' => ['columns' => 3, 'show_details_link' => true],
                'is_enabled' => true,
                'sort_order' => 3,
            ],
            [
                'key' => 'featured_news',
                'title' => 'Berita & Informasi Terbaru',
                'type' => 'news',
                'config' => ['item_count' => 3, 'show_category' => true],
                'is_enabled' => true,
                'sort_order' => 4,
            ],
            [
                'key' => 'upcoming_events',
                'title' => 'Agenda & Kegiatan Mendatang',
                'type' => 'events',
                'config' => ['item_count' => 3],
                'is_enabled' => true,
                'sort_order' => 5,
            ],
            [
                'key' => 'gallery_preview',
                'title' => 'Galeri Dokumentasi Kegiatan',
                'type' => 'gallery',
                'config' => ['album_count' => 3],
                'is_enabled' => true,
                'sort_order' => 6,
            ],
            [
                'key' => 'admissions_cta',
                'title' => 'Banner Ajakan PMB 2026/2027',
                'type' => 'admission_cta',
                'config' => ['highlight' => true],
                'is_enabled' => true,
                'sort_order' => 7,
            ],
        ];

        foreach ($sections as $sec) {
            HomepageSection::updateOrCreate(['key' => $sec['key']], $sec);
        }

        // 2. Hero Slides
        $slides = [
            [
                'title' => 'Mewujudkan Generasi Emas Berkarakter & Berwawasan Global',
                'subtitle' => 'Pendidikan integratif holistik berbasis sains, teknologi, dan akhlak mulia.',
                'image_path' => 'slides/hero-slide-1.jpg',
                'button_label' => 'Daftar PMB 2026/2027',
                'button_url' => '/admissions',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Pusat Keunggulan Riset & Inovasi Teknologi Vokasi',
                'subtitle' => 'Didukung fasilitas laboratorium modern dan kemitraan puluhan industri terkemuka.',
                'image_path' => 'slides/hero-slide-2.jpg',
                'button_label' => 'Jelajahi Unit Sekolah',
                'button_url' => '/institutions',
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($slides as $slide) {
            HomepageSlide::updateOrCreate(
                ['title' => $slide['title']],
                $slide
            );
        }
    }
}
