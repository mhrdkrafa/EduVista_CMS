<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Institution;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first() ?? User::factory()->create();
        $sma = Institution::where('slug', 'sma-eduvista-unggulan')->first();
        $smk = Institution::where('slug', 'smk-eduvista-teknologi')->first();
        $smp = Institution::where('slug', 'smp-eduvista-prestasi')->first();

        $catBerita = Category::where('slug', 'berita-utama')->first();
        $catPrestasi = Category::where('slug', 'prestasi-siswa')->first();
        $catArtikel = Category::where('slug', 'artikel-wawasan')->first();
        $catPengumuman = Category::where('slug', 'pengumuman-resmi')->first();

        $tags = Tag::all();

        $posts = [
            [
                'title' => 'Siswa SMA EduVista Raih Medali Emas Olimpiade Sains Nasional (OSN) 2026',
                'slug' => 'siswa-sma-eduvista-raih-medali-emas-osn-2026',
                'type' => 'news',
                'institution_id' => $sma?->id,
                'category_id' => $catPrestasi?->id,
                'author_id' => $admin->id,
                'excerpt' => 'Tim sains kebanggaan SMA EduVista Unggulan berhasil mempersembahkan medali emas bidang Fisika dan Informatika tingkat nasional.',
                'body' => '<p>Prestasi membanggakan kembali diukir oleh peserta didik SMA EduVista Unggulan dalam ajang bergengsi Olimpiade Sains Nasional (OSN) 2026 yang diselenggarakan di Jakarta. Melalui dedikasi pembinaan intensif dan ketekunan belajar, kontingen EduVista sukses membawa pulang 2 medali emas dan 1 medali perak.</p><p>Kepala Sekolah SMA EduVista Unggulan menyampaikan rasa syukur dan apresiasi setinggi-tingginya kepada para siswa, guru pembimbing, serta orang tua yang senantiasa memberikan dukungan moral maupun fasilitas riset yang mumpuni.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'is_featured' => true,
                'seo_title' => 'Siswa SMA EduVista Raih Emas OSN 2026',
                'seo_description' => 'Prestasi gemilang kontingen SMA EduVista dalam ajang OSN 2026 bidang Fisika dan Informatika.',
            ],
            [
                'title' => 'Pendaftaran Peserta Didik Baru (PMB) Tahun Ajaran 2026/2027 Resmi Dibuka',
                'slug' => 'pendaftaran-peserta-didik-baru-ta-2026-2027-resmi-dibuka',
                'type' => 'announcement',
                'institution_id' => null,
                'category_id' => $catPengumuman?->id,
                'author_id' => $admin->id,
                'excerpt' => 'Yayasan Pendidikan EduVista Nusantara membuka pendaftaran siswa baru untuk jenjang TK, SD, SMP, SMA, dan SMK dengan berbagai skema beasiswa prestasi.',
                'body' => '<p>Yayasan Pendidikan EduVista Nusantara secara resmi mengumumkan pembukaan Penerimaan Peserta Didik Baru (PMB) Tahun Ajaran 2026/2027 untuk seluruh unit pendidikan di bawah naungannya. Proses pendaftaran dilaksanakan secara terintegrasi melalui portal resmi PMB EduVista.</p><p>Tersedia berbagai jalur pendaftaran, mulai dari Jalur Prestasi Akademik, Jalur Minat Bakat, hingga Jalur Afirmasi Beasiswa Penuh bagi peserta didik berprestasi dari keluarga prasejahtera.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'is_featured' => true,
                'seo_title' => 'PMB EduVista TA 2026/2027 Resmi Dibuka',
                'seo_description' => 'Informasi lengkap pendaftaran siswa baru semua jenjang di Yayasan EduVista Nusantara.',
            ],
            [
                'title' => 'Membangun Literasi Kritis Anak di Era Kecerdasan Buatan (AI)',
                'slug' => 'membangun-literasi-kritis-anak-di-era-kecerdasan-buatan',
                'type' => 'article',
                'institution_id' => null,
                'category_id' => $catArtikel?->id,
                'author_id' => $admin->id,
                'excerpt' => 'Bagaimana pendidik dan orang tua dapat menumbuhkan daya nalar kritis peserta didik agar mampu berkolaborasi secara bijak dengan teknologi kecerdasan buatan.',
                'body' => '<p>Kehadiran Generative AI telah mengubah lanskap pendidikan dunia secara mendasar. Di lingkungan EduVista, teknologi tidak dipandang sebagai ancaman melainkan sebagai akselerator kreativitas yang harus diimbangi dengan integritas akademik dan etika digital yang kokoh.</p><p>Melalui kurikulum Computational Thinking dan Project-Based Learning, peserta didik dibimbing untuk tidak hanya menjadi konsumen informasi, melainkan pencipta solusi yang memiliki empati sosial tinggi.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(7),
                'is_featured' => false,
                'seo_title' => 'Literasi Kritis di Era AI — Opini EduVista',
                'seo_description' => 'Panduan mendidik generasi muda agar cerdas dan beretika dalam memanfaatkan kecerdasan buatan.',
            ],
            [
                'title' => 'SMK EduVista Gandeng 15 Perusahaan Teknologi untuk Program Magang Industri',
                'slug' => 'smk-eduvista-gandeng-15-perusahaan-teknologi-magang-industri',
                'type' => 'news',
                'institution_id' => $smk?->id,
                'category_id' => $catBerita?->id,
                'author_id' => $admin->id,
                'excerpt' => 'Langkah strategis memperkuat kesiapan kerja vokasi dengan kurikulum berbasis industri dan magang bersertifikasi.',
                'body' => '<p>SMK EduVista Teknologi menandatangani Nota Kesepahaman (MoU) kemitraan strategis dengan 15 perusahaan teknologi informasi dan software house nasional. Kemitraan ini mencakup penyelarasan kurikulum kejuruan, program guru tamu dari industri, serta jaminan penempatan magang bagi seluruh siswa kelas XI dan XII.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(10),
                'is_featured' => true,
                'seo_title' => 'Kemitraan Industri SMK EduVista Teknologi',
                'seo_description' => 'MoU kerja sama vokasi SMK EduVista dengan 15 perusahaan industri IT.',
            ],
            [
                'title' => 'Pekan Olahraga & Seni (PORSENI) SMP EduVista 2026 Berlangsung Meriah',
                'slug' => 'pekan-olahraga-dan-seni-porseni-smp-eduvista-2026',
                'type' => 'news',
                'institution_id' => $smp?->id,
                'category_id' => $catBerita?->id,
                'author_id' => $admin->id,
                'excerpt' => 'Ratusan siswa menampilkan bakat terbaik dalam kompetisi olahraga, teater musikal, dan pameran karya seni rupa ramah lingkungan.',
                'body' => '<p>Kegiatan tahunan Pekan Olahraga dan Seni (PORSENI) SMP EduVista Prestasi sukses menyatukan semangat sportivitas dan kreativitas seluruh civitas sekolah. Kegiatan ditutup dengan pementasan teater musikal nusantara dan pelelangan karya seni daur ulang siswa untuk program donasi sosial.</p>',
                'status' => 'published',
                'published_at' => now()->subDays(14),
                'is_featured' => false,
                'seo_title' => 'PORSENI SMP EduVista 2026 Meriah',
                'seo_description' => 'Kemeriahan ajang kompetisi olahraga dan seni tahunan peserta didik SMP EduVista.',
            ],
        ];

        foreach ($posts as $postData) {
            $post = Post::updateOrCreate(
                ['slug' => $postData['slug']],
                $postData
            );

            // Attach 2 random tags
            if ($tags->count() > 0) {
                $post->tags()->sync($tags->random(min(3, $tags->count()))->pluck('id'));
            }
        }
    }
}
