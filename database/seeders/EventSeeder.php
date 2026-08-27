<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Institution;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $sma = Institution::where('slug', 'sma-eduvista-unggulan')->first();
        $smk = Institution::where('slug', 'smk-eduvista-teknologi')->first();

        $events = [
            [
                'title' => 'EduVista Science & Tech Expo 2026',
                'slug' => 'eduvista-science-and-tech-expo-2026',
                'institution_id' => $smk?->id,
                'description' => 'Pameran inovasi riset, demonstrasi karya teknologi robotika, IoT, dan software buatan peserta didik lintas jenjang.',
                'location' => 'Main Convention Hall Kampus Terpadu EduVista',
                'starts_at' => now()->addDays(14)->setTime(8, 0),
                'ends_at' => now()->addDays(15)->setTime(16, 0),
                'is_published' => true,
            ],
            [
                'title' => 'Parenting Gathering: Mendidik Anak Berkarakter Tangguh',
                'slug' => 'parenting-gathering-mendidik-anak-tangguh',
                'institution_id' => null,
                'description' => 'Seminar interaktif bersama psikolog pendidikan nasional untuk menyelaraskan pola asuh keluarga dengan budaya belajar sekolah.',
                'location' => 'Auditorium Utama Yayasan EduVista',
                'starts_at' => now()->addDays(20)->setTime(9, 0),
                'ends_at' => now()->addDays(20)->setTime(12, 30),
                'is_published' => true,
            ],
            [
                'title' => 'Simulasi & Tryout Akbar Masuk Perguruan Tinggi Negeri (SNBT 2027)',
                'slug' => 'simulasi-dan-tryout-akbar-snbt-2027',
                'institution_id' => $sma?->id,
                'description' => 'Uji coba tes potensi skolastik dan literasi berbasis komputer untuk seluruh siswa kelas XII dan peserta umum.',
                'location' => 'Lab Komputer SMA EduVista Unggulan',
                'starts_at' => now()->addDays(28)->setTime(7, 30),
                'ends_at' => now()->addDays(28)->setTime(13, 0),
                'is_published' => true,
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(['slug' => $event['slug']], $event);
        }
    }
}
