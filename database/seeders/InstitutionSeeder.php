<?php

namespace Database\Seeders;

use App\Models\Institution;
use App\Models\InstitutionSocialLink;
use Illuminate\Database\Seeder;

class InstitutionSeeder extends Seeder
{
    public function run(): void
    {
        $institutions = [
            [
                'name' => 'TK EduVista Ceria',
                'slug' => 'tk-eduvista-ceria',
                'code' => 'TK-EDV',
                'type' => 'TK / PAUD',
                'short_description' => 'Membina fitrah kebaikan, keceriaan, kreativitas, dan fondasi literasi sejak usia dini.',
                'description' => 'TK EduVista Ceria dirancang sebagai rumah kedua bagi anak usia 3-6 tahun untuk bereksplorasi secara aktif, menumbuhkan rasa percaya diri, dan menanamkan nilai-nilai karakter luhur melalui metode play-based learning.',
                'address' => 'Kampus 1, Jl. Melati Ceria No. 12, Jakarta Selatan',
                'phone' => '(021) 7890-1111',
                'email' => 'tk@eduvista.test',
                'principal_name' => 'Hj. Siti Rahmawati, S.Pd., M.M.',
                'student_count' => 120,
                'teacher_count' => 12,
                'staff_count' => 4,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'SD EduVista Cendekia',
                'slug' => 'sd-eduvista-cendekia',
                'code' => 'SD-EDV',
                'type' => 'Sekolah Dasar (SD)',
                'short_description' => 'Sekolah dasar unggulan dengan kurikulum integratif sains, bahasa, dan penguatan karakter.',
                'description' => 'SD EduVista Cendekia mengedepankan pendekatan deep learning yang merangsang daya kritis dan rasa ingin tahu siswa melalui pembelajaran interaktif, laboratorium sains terpadu, dan penguasaan dwibahasa.',
                'address' => 'Kampus 2, Jl. Cendekia No. 45, Jakarta Selatan',
                'phone' => '(021) 7890-2222',
                'email' => 'sd@eduvista.test',
                'principal_name' => 'Drs. Ahmad Fauzi, M.Pd.',
                'student_count' => 480,
                'teacher_count' => 36,
                'staff_count' => 10,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'SMP EduVista Prestasi',
                'slug' => 'smp-eduvista-prestasi',
                'code' => 'SMP-EDV',
                'type' => 'Sekolah Menengah Pertama (SMP)',
                'short_description' => 'Mengembangkan bakat kepemimpinan, riset muda, dan pencapaian akademik berstandar internasional.',
                'description' => 'SMP EduVista Prestasi membekali generasi remaja dengan ketangguhan mental, penguasaan coding dasar & robotika, literasi digital bertanggung jawab, serta pembinaan minat bakat olimpiade.',
                'address' => 'Kampus 3, Jl. Prestasi Utama No. 78, Jakarta Selatan',
                'phone' => '(021) 7890-3333',
                'email' => 'smp@eduvista.test',
                'principal_name' => 'Bambang Sudarsono, M.Sc.',
                'student_count' => 540,
                'teacher_count' => 42,
                'staff_count' => 12,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'SMA EduVista Unggulan',
                'slug' => 'sma-eduvista-unggulan',
                'code' => 'SMA-EDV',
                'type' => 'Sekolah Menengah Atas (SMA)',
                'short_description' => 'Gerbang menuju perguruan tinggi ternama nasional dan global dengan bimbingan karier terarah.',
                'description' => 'SMA EduVista Unggulan memfokuskan siswa pada kesiapan perguruan tinggi dunia, riset ilmiah remaja, program pertukaran budaya, dan pengembangan jiwa kewirausahaan sosial berbasis STEAM.',
                'address' => 'Kampus 4, Jl. Unggulan Raya No. 99, Jakarta Selatan',
                'phone' => '(021) 7890-4444',
                'email' => 'sma@eduvista.test',
                'principal_name' => 'Dr. Rina Handayani, M.Ed.',
                'student_count' => 620,
                'teacher_count' => 48,
                'staff_count' => 15,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'SMK EduVista Teknologi',
                'slug' => 'smk-eduvista-teknologi',
                'code' => 'SMK-EDV',
                'type' => 'Sekolah Menengah Kejuruan (SMK)',
                'short_description' => 'Vokasi modern berbasis industri teknologi informasi, rekayasa perangkat lunak, dan multimedia.',
                'description' => 'SMK EduVista Teknologi bekerja sama dengan puluhan mitra industri IT untuk memastikan lulusan memiliki sertifikasi kompetensi internasional, pengalaman teaching factory nyata, dan daya saing kerja tinggi.',
                'address' => 'Kampus 5, Jl. Teknologi Industri No. 101, Jakarta Selatan',
                'phone' => '(021) 7890-5555',
                'email' => 'smk@eduvista.test',
                'principal_name' => 'Ir. Hendra Wijaya, M.Kom.',
                'student_count' => 580,
                'teacher_count' => 45,
                'staff_count' => 14,
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($institutions as $data) {
            $inst = Institution::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            // Add social links
            InstitutionSocialLink::updateOrCreate(
                ['institution_id' => $inst->id, 'platform' => 'instagram'],
                ['url' => 'https://instagram.com/' . $inst->slug, 'sort_order' => 1]
            );

            InstitutionSocialLink::updateOrCreate(
                ['institution_id' => $inst->id, 'platform' => 'youtube'],
                ['url' => 'https://youtube.com/@' . $inst->slug, 'sort_order' => 2]
            );
        }
    }
}
