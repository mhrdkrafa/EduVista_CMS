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
                'type' => 'hero_slider',
                'config' => [
                    'show_cta' => true,
                    'cta_text' => 'Daftar PMB 2026/2027',
                    'cta_url' => '/admissions',
                ],
                'is_enabled' => true,
                'sort_order' => 1,
            ],
            [
                'key' => 'institutions_grid',
                'title' => 'Pilihan Unit Pendidikan Kami',
                'type' => 'institutions_grid',
                'config' => [
                    'kicker' => 'Pendidikan Berkelanjutan',
                    'title' => 'Pilihan Unit Pendidikan Kami',
                    'description' => 'Dari usia dini hingga kejuruan siap kerja, kami menyediakan ekosistem belajar yang menyeluruh.',
                    'limit' => 6,
                ],
                'is_enabled' => true,
                'sort_order' => 2,
            ],
            [
                'key' => 'featured_posts',
                'title' => 'Kabar Terbaru & Prestasi',
                'type' => 'featured_posts',
                'config' => [
                    'kicker' => 'Warta & Informasi',
                    'title' => 'Kabar Terbaru & Prestasi',
                    'description' => 'Ikuti perkembangan aktivitas, capaian prestasi siswa, dan artikel edukatif terkini.',
                    'limit' => 3,
                ],
                'is_enabled' => true,
                'sort_order' => 3,
            ],
            [
                'key' => 'upcoming_events',
                'title' => 'Kegiatan & Acara Mendatang',
                'type' => 'upcoming_events',
                'config' => [
                    'kicker' => 'Agenda Sekolah',
                    'title' => 'Kegiatan & Acara Mendatang',
                    'limit' => 3,
                ],
                'is_enabled' => true,
                'sort_order' => 4,
            ],
            [
                'key' => 'gallery_preview',
                'title' => 'Galeri Foto Kegiatan',
                'type' => 'gallery_preview',
                'config' => [
                    'kicker' => 'Dokumentasi Visual',
                    'title' => 'Galeri Foto Kegiatan',
                    'limit' => 3,
                ],
                'is_enabled' => true,
                'sort_order' => 5,
            ],
            [
                'key' => 'admissions_cta',
                'title' => 'Siap Menjadi Bagian dari EduVista?',
                'type' => 'admissions_cta',
                'config' => [
                    'title' => 'Siap Menjadi Bagian dari Keluarga Besar EduVista?',
                    'description' => 'Pendaftaran siswa baru (PMB) tahun ajaran 2026/2027 telah dibuka dengan berbagai jalur beasiswa prestasi dan fasilitas modern.',
                    'cta_text' => 'Daftar PMB Sekarang',
                    'cta_url' => '/admissions',
                ],
                'is_enabled' => true,
                'sort_order' => 6,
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
