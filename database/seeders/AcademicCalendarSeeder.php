<?php

namespace Database\Seeders;

use App\Models\AcademicCalendar;
use Illuminate\Database\Seeder;

class AcademicCalendarSeeder extends Seeder
{
    public function run(): void
    {
        $calendars = [
            [
                'academic_year' => '2026/2027',
                'term' => 'Semester Ganjil',
                'title' => 'Kalender Akademik Semester Ganjil TA 2026/2027',
                'description' => 'Jadwal Masa Pengenalan Lingkungan Sekolah (MPLS), Asesmen Tengah Semester, Asesmen Akhir Semester, dan Pembagian Rapor.',
                'start_date' => '2026-07-15',
                'end_date' => '2026-12-22',
                'file_path' => 'calendars/kalender-ganjil-2026-2027.pdf',
                'is_active' => true,
            ],
            [
                'academic_year' => '2026/2027',
                'term' => 'Semester Genap',
                'title' => 'Kalender Akademik Semester Genap TA 2026/2027',
                'description' => 'Jadwal Pembelajaran Efektif, Ujian Praktik Kejuruan, Ujian Sekolah, Wisuda, dan Libur Kenaikan Kelas.',
                'start_date' => '2027-01-05',
                'end_date' => '2027-06-25',
                'file_path' => 'calendars/kalender-genap-2026-2027.pdf',
                'is_active' => true,
            ],
        ];

        foreach ($calendars as $cal) {
            AcademicCalendar::updateOrCreate(
                ['academic_year' => $cal['academic_year'], 'term' => $cal['term']],
                $cal
            );
        }
    }
}
