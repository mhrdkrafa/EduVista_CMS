<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'Akademik', 'slug' => 'akademik'],
            ['name' => 'Prestasi', 'slug' => 'prestasi'],
            ['name' => 'Olimpiade Sains', 'slug' => 'olimpiade-sains'],
            ['name' => 'Ekstrakurikuler', 'slug' => 'ekstrakurikuler'],
            ['name' => 'Robotika', 'slug' => 'robotika'],
            ['name' => 'Teknologi AI', 'slug' => 'teknologi-ai'],
            ['name' => 'Karakter & Budi Pekerti', 'slug' => 'karakter-budi-pekerti'],
            ['name' => 'PMB 2026', 'slug' => 'pmb-2026'],
            ['name' => 'Beasiswa', 'slug' => 'beasiswa'],
            ['name' => 'Kegiatan Lapangan', 'slug' => 'kegiatan-lapangan'],
        ];

        foreach ($tags as $tag) {
            Tag::updateOrCreate(['slug' => $tag['slug']], $tag);
        }
    }
}
