<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Post categories
            ['name' => 'Berita Utama', 'slug' => 'berita-utama', 'type' => 'post', 'description' => 'Informasi dan warta utama kegiatan institusi.'],
            ['name' => 'Prestasi Siswa', 'slug' => 'prestasi-siswa', 'type' => 'post', 'description' => 'Dokumentasi kejuaraan dan pencapaian akademik maupun non-akademik.'],
            ['name' => 'Artikel & Wawasan', 'slug' => 'artikel-wawasan', 'type' => 'post', 'description' => 'Karya tulis edukatif dari pendidik dan pakar pembelajaran.'],
            ['name' => 'Pengumuman Resmi', 'slug' => 'pengumuman-resmi', 'type' => 'post', 'description' => 'Pemberitahuan resmi dari yayasan dan manajemen sekolah.'],
            ['name' => 'Kisah Inspiratif', 'slug' => 'kisah-inspiratif', 'type' => 'post', 'description' => 'Kisah alumni, teladan guru, dan karya inovasi siswa.'],

            // Document categories
            ['name' => 'Panduan & Kurikulum', 'slug' => 'panduan-kurikulum', 'type' => 'document', 'description' => 'Buku pedoman belajar, kurikulum, dan tata tertib.'],
            ['name' => 'Formulir & Administrasi', 'slug' => 'formulir-administrasi', 'type' => 'document', 'description' => 'Formulir izin, surat keterangan, dan kelengkapan berkas.'],
            ['name' => 'Brosur & Profil', 'slug' => 'brosur-profil', 'type' => 'document', 'description' => 'Brosur informasi sekolah dan materi admisi pendaftaran.'],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
