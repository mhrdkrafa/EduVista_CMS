<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Document;
use App\Models\Institution;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $catPanduan = Category::where('slug', 'panduan-kurikulum')->first();
        $catBrosur = Category::where('slug', 'brosur-profil')->first();
        $catFormulir = Category::where('slug', 'formulir-administrasi')->first();

        $sma = Institution::where('slug', 'sma-eduvista-unggulan')->first();

        $docs = [
            [
                'title' => 'Brosur Informasi Pendaftaran PMB Tahun Ajaran 2026/2027',
                'slug' => 'brosur-informasi-pendaftaran-pmb-2026-2027',
                'category_id' => $catBrosur?->id,
                'institution_id' => null,
                'description' => 'Panduan lengkap persyaratan, rincian biaya, jadwal seleksi, dan profil semua unit sekolah.',
                'file_path' => 'documents/brosur-pmb-2026.pdf',
                'file_name' => 'Brosur-PMB-EduVista-2026-2027.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 3450000,
                'version' => '1.2',
                'published_at' => now(),
                'is_public' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Buku Pedoman Akademik & Tata Tertib Siswa SMA EduVista',
                'slug' => 'buku-pedoman-akademik-dan-tata-tertib-siswa-sma',
                'category_id' => $catPanduan?->id,
                'institution_id' => $sma?->id,
                'description' => 'Pedoman hak, kewajiban, tata krama, sistem penilaian, dan aturan tata tertib peserta didik.',
                'file_path' => 'documents/pedoman-akademik-sma.pdf',
                'file_name' => 'Pedoman-Akademik-SMA-EduVista.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 2100000,
                'version' => '2.0',
                'published_at' => now(),
                'is_public' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Formulir Pengajuan Surat Izin & Dispensasi Kegiatan Siswa',
                'slug' => 'formulir-pengajuan-surat-izin-dan-dispensasi',
                'category_id' => $catFormulir?->id,
                'institution_id' => null,
                'description' => 'Formulir resmi permohonan izin cuti belajar, sakit, atau dispensasi tugas perlombaan.',
                'file_path' => 'documents/formulir-izin-dispensasi.pdf',
                'file_name' => 'Formulir-Izin-Dispensasi-EduVista.pdf',
                'mime_type' => 'application/pdf',
                'file_size' => 450000,
                'version' => '1.0',
                'published_at' => now(),
                'is_public' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($docs as $doc) {
            Document::updateOrCreate(['slug' => $doc['slug']], $doc);
        }
    }
}
