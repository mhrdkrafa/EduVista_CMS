<?php

namespace Database\Seeders;

use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use App\Models\Institution;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $sma = Institution::where('slug', 'sma-eduvista-unggulan')->first();
        $sd = Institution::where('slug', 'sd-eduvista-cendekia')->first();

        $albums = [
            [
                'title' => 'Dokumentasi Wisuda & Pelepasan Angkatan Ke-15 SMA EduVista',
                'slug' => 'wisuda-angkatan-15-sma-eduvista',
                'institution_id' => $sma?->id,
                'description' => 'Momen penuh haru dan kebanggaan pelepasan wisudawan SMA EduVista Unggulan menuju gerbang perguruan tinggi ternama dunia.',
                'event_date' => now()->subMonths(2)->format('Y-m-d'),
                'is_published' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Festival Sains Cilik & Pameran Robotika SD EduVista',
                'slug' => 'festival-sains-cilik-dan-robotika-sd-eduvista',
                'institution_id' => $sd?->id,
                'description' => 'Eksplorasi kecerdasan dan kreativitas siswa SD EduVista Cendekia dalam merakit purwarupa robot sederhana dan eksperimen sains seru.',
                'event_date' => now()->subMonth()->format('Y-m-d'),
                'is_published' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Peringatan Hari Guru Nasional & Apresiasi Pendidik Teladan',
                'slug' => 'peringatan-hari-guru-nasional-eduvista',
                'institution_id' => null,
                'description' => 'Upacara khidmat dan penganugerahan guru teladan lintas unit pendidikan Yayasan EduVista Nusantara.',
                'event_date' => now()->subMonths(3)->format('Y-m-d'),
                'is_published' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($albums as $albumData) {
            $album = GalleryAlbum::updateOrCreate(
                ['slug' => $albumData['slug']],
                $albumData
            );

            // Add 3 sample photo records per album
            for ($i = 1; $i <= 3; $i++) {
                GalleryPhoto::updateOrCreate(
                    ['album_id' => $album->id, 'sort_order' => $i],
                    [
                        'path' => 'photos/sample-' . $i . '.jpg',
                        'caption' => 'Momen Dokumentasi ' . $album->title . ' Bagian ' . $i,
                        'alt_text' => 'Foto ' . $album->title,
                    ]
                );
            }
        }
    }
}
