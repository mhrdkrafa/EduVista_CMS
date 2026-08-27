<?php

namespace Database\Seeders;

use App\Models\AdmissionFaq;
use App\Models\AdmissionFee;
use App\Models\AdmissionProgram;
use App\Models\AdmissionRequirement;
use App\Models\AdmissionStep;
use App\Models\Document;
use App\Models\Institution;
use Illuminate\Database\Seeder;

class AdmissionSeeder extends Seeder
{
    public function run(): void
    {
        $brochure = Document::where('slug', 'brosur-informasi-pendaftaran-pmb-2026-2027')->first();
        $institutions = Institution::all();

        $program = AdmissionProgram::updateOrCreate(
            ['slug' => 'pmb-eduvista-ta-2026-2027'],
            [
                'title' => 'Penerimaan Peserta Didik Baru (PMB) TA 2026/2027',
                'academic_year' => '2026/2027',
                'description' => 'Program seleksi penerimaan siswa baru terpadu untuk jenjang TK, SD, SMP, SMA, dan SMK di lingkungan Yayasan Pendidikan EduVista Nusantara. Tersedia jalur reguler, prestasi, dan beasiswa unggulan.',
                'hero_image_path' => null,
                'status' => 'open',
                'opens_at' => now()->subMonth(),
                'closes_at' => now()->addMonths(3),
                'registration_url' => 'https://pmb.eduvista.test/daftar',
                'brochure_document_id' => $brochure?->id,
                'contact_name' => 'Tim Panitia PMB EduVista',
                'contact_phone' => '0812-9876-5432',
                'contact_email' => 'pmb@eduvista.test',
            ]
        );

        // Attach institutions
        if ($institutions->count() > 0) {
            $program->institutions()->sync($institutions->pluck('id'));
        }

        // Requirements
        $requirements = [
            ['title' => 'Fotokopi Akta Kelahiran & Kartu Keluarga (KK)', 'description' => 'Masing-masing 2 lembar yang masih berlaku dan terbaca jelas.'],
            ['title' => 'Salinan Rapor 2 Semester Terakhir', 'description' => 'Dilegalisir oleh pihak sekolah asal bagi pendaftar jenjang SD, SMP, SMA, dan SMK.'],
            ['title' => 'Pas Foto Berwarna Terbaru (3x4)', 'description' => 'Sebanyak 3 lembar dengan latar belakang warna biru atau merah.'],
            ['title' => 'Sertifikat / Piagam Kejuaraan (Opsional)', 'description' => 'Khusus pendaftar Jalur Prestasi minimal tingkat kota/kabupaten.'],
        ];

        foreach ($requirements as $i => $req) {
            AdmissionRequirement::updateOrCreate(
                ['admission_program_id' => $program->id, 'title' => $req['title']],
                ['description' => $req['description'], 'sort_order' => $i + 1]
            );
        }

        // Steps
        $steps = [
            ['title' => '1. Registrasi Akun Online', 'description' => 'Mengisi formulir biodata awal pendaftar dan memilih unit institusi tujuan di portal PMB.'],
            ['title' => '2. Pembayaran Biaya Pendaftaran', 'description' => 'Melakukan transfer biaya seleksi melalui Virtual Account bank resmi yang tertera di sistem.'],
            ['title' => '3. Pengunggahan Dokumen Berkas', 'description' => 'Mengunggah pindaian (scan) berkas persyaratan lengkap melalui dashboard pendaftar.'],
            ['title' => '4. Tes Pemetaan & Wawancara', 'description' => 'Mengikuti observasi kesiapan belajar (TK/SD) atau tes pemetaan potensi & wawancara (SMP/SMA/SMK).'],
            ['title' => '5. Pengumuman & Daftar Ulang', 'description' => 'Melihat status kelulusan secara online dan menyelesaikan administrasi daftar ulang sesuai jadwal.'],
        ];

        foreach ($steps as $i => $step) {
            AdmissionStep::updateOrCreate(
                ['admission_program_id' => $program->id, 'title' => $step['title']],
                ['description' => $step['description'], 'sort_order' => $i + 1]
            );
        }

        // Fees
        $fees = [
            ['name' => 'Biaya Formulir & Seleksi', 'amount' => 250000, 'description' => 'Biaya administrasi pendaftaran dan tes pemetaan potensi siswa.'],
            ['name' => 'Biaya Pengembangan Pendidikan (Uang Pangkal)', 'amount' => 8500000, 'description' => 'Dibayarkan sekali di awal masuk, sudah termasuk fasilitas sarana prasarana modern.'],
            ['name' => 'SPP Bulanan (Termasuk E-Learning & Ekstrakurikuler)', 'amount' => 650000, 'description' => 'Iuran pendidikan bulanan yang mencakup seluruh layanan akademik dan modul digital.'],
            ['name' => 'Seragam Sekolah Lengkap (5 Stel)', 'amount' => 1200000, 'description' => 'Seragam formal, batik identitas, pramuka, olahraga, dan pakaian lab/kejuruan.'],
        ];

        foreach ($fees as $i => $fee) {
            AdmissionFee::updateOrCreate(
                ['admission_program_id' => $program->id, 'name' => $fee['name']],
                [
                    'amount' => $fee['amount'],
                    'description' => $fee['description'],
                    'is_active' => true,
                    'sort_order' => $i + 1,
                ]
            );
        }

        // FAQs
        $faqs = [
            [
                'question' => 'Apakah tersedia beasiswa bagi calon siswa berprestasi?',
                'answer' => 'Ya, Yayasan EduVista menyediakan Beasiswa Prestasi Bebas Biaya Uang Pangkal hingga 100% bagi siswa yang memiliki prestasi akademik juara 1-3 tingkat kota/provinsi/nasional.',
            ],
            [
                'question' => 'Bagaimana prosedur seleksi jika pendaftar berada di luar kota?',
                'answer' => 'Seluruh tahapan tes potensi dan wawancara orang tua dapat difasilitasi secara daring (online) melalui video conference terkoordinasi.',
            ],
            [
                'question' => 'Apakah biaya masuk dapat dicicil / diangsur?',
                'answer' => 'Biaya pengembangan dapat diangsur maksimal 3 kali pembayaran sesuai dengan surat kesepakatan komitmen saat daftar ulang.',
            ],
        ];

        foreach ($faqs as $i => $faq) {
            AdmissionFaq::updateOrCreate(
                ['admission_program_id' => $program->id, 'question' => $faq['question']],
                ['answer' => $faq['answer'], 'sort_order' => $i + 1]
            );
        }
    }
}
