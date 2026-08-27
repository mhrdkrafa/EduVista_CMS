<?php

namespace App\Services;

use App\Models\AdmissionProgram;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\HomepageSlide;
use App\Models\Institution;
use App\Models\Post;

class HomepageSectionRegistry
{
    /**
     * Get all registered section types and metadata.
     */
    public static function getRegisteredTypes(): array
    {
        return [
            'hero_slider' => [
                'name' => 'Hero Banner Slider',
                'description' => 'Slider carousel banner utama dengan tombol aksi pendaftaran.',
                'component' => 'sections.hero-slider',
                'default_config' => [
                    'show_cta' => true,
                    'cta_text' => 'Daftar PMB 2026/2027',
                    'cta_url' => '/admissions',
                ],
            ],
            'institutions_grid' => [
                'name' => 'Grid Unit Pendidikan',
                'description' => 'Daftar seluruh unit sekolah (TK, SD, SMP, SMA, SMK) dengan profil ringkas.',
                'component' => 'sections.institutions-grid',
                'default_config' => [
                    'kicker' => 'Pendidikan Berkelanjutan',
                    'title' => 'Pilihan Unit Pendidikan Kami',
                    'description' => 'Dari usia dini hingga kejuruan siap kerja, kami menyediakan ekosistem belajar menyeluruh.',
                    'limit' => 6,
                ],
            ],
            'featured_posts' => [
                'name' => 'Warta & Artikel Pilihan',
                'description' => 'Sorotan berita kegiatan, artikel edukasi, dan pengumuman terbaru.',
                'component' => 'sections.featured-posts',
                'default_config' => [
                    'kicker' => 'Warta & Informasi',
                    'title' => 'Kabar Terbaru & Prestasi',
                    'description' => 'Ikuti perkembangan aktivitas, capaian prestasi siswa, dan artikel edukatif terkini.',
                    'limit' => 3,
                ],
            ],
            'upcoming_events' => [
                'name' => 'Agenda & Acara Mendatang',
                'description' => 'Kalender kegiatan sekolah, perlombaan, seminar, dan workshop.',
                'component' => 'sections.upcoming-events',
                'default_config' => [
                    'kicker' => 'Agenda Sekolah',
                    'title' => 'Kegiatan & Acara Mendatang',
                    'description' => 'Informasi jadwal kegiatan sekolah dan perayaan akademik terdekat.',
                    'limit' => 3,
                ],
            ],
            'gallery_preview' => [
                'name' => 'Cuplikan Galeri Dokumentasi',
                'description' => 'Pratinjau album foto kegiatan dan momen bersejarah sekolah.',
                'component' => 'sections.gallery-preview',
                'default_config' => [
                    'kicker' => 'Dokumentasi Visual',
                    'title' => 'Galeri Foto Kegiatan',
                    'description' => 'Potret kegiatan pembelajaran, seni budaya, dan prestasi siswa.',
                    'limit' => 3,
                ],
            ],
            'admissions_cta' => [
                'name' => 'Banner Ajakan PMB',
                'description' => 'Banner konversi pendaftaran peserta didik baru dengan tautan pendaftaran.',
                'component' => 'sections.admissions-cta',
                'default_config' => [
                    'title' => 'Siap Menjadi Bagian dari Keluarga Besar EduVista?',
                    'description' => 'Pendaftaran siswa baru (PMB) tahun ajaran 2026/2027 telah dibuka dengan berbagai jalur beasiswa prestasi.',
                    'cta_text' => 'Daftar PMB Sekarang',
                    'cta_url' => '/admissions',
                ],
            ],
            'stats_bar' => [
                'name' => 'Bar Statistik & Metrik',
                'description' => 'Ringkasan angka statistik total unit, peserta didik, pendidik, dan akreditasi.',
                'component' => 'sections.stats-bar',
                'default_config' => [
                    'show_units' => true,
                    'show_students' => true,
                    'show_teachers' => true,
                    'show_accreditation' => true,
                ],
            ],
        ];
    }

    /**
     * Resolve section data required for rendering a given section type.
     */
    public static function resolveDataForType(string $type, array $config = []): array
    {
        return match ($type) {
            'hero_slider' => [
                'slides' => HomepageSlide::active()->get(),
                'activeAdmission' => AdmissionProgram::open()->first(),
                'institutions' => Institution::active()->get(),
            ],
            'institutions_grid' => [
                'institutions' => Institution::active()->limit($config['limit'] ?? 6)->get(),
            ],
            'featured_posts' => [
                'posts' => Post::published()->with(['category', 'institution'])->latest('published_at')->limit($config['limit'] ?? 3)->get(),
            ],
            'upcoming_events' => [
                'events' => Event::upcoming()->with('institution')->limit($config['limit'] ?? 3)->get(),
            ],
            'gallery_preview' => [
                'albums' => GalleryAlbum::published()->with('photos')->latest('event_date')->limit($config['limit'] ?? 3)->get(),
            ],
            'admissions_cta' => [
                'activeAdmission' => AdmissionProgram::open()->first(),
            ],
            'stats_bar' => [
                'institutions' => Institution::active()->get(),
            ],
            default => [],
        };
    }
}
