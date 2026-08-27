<?php

namespace Database\Seeders;

use App\Models\WebsiteSetting;
use Illuminate\Database\Seeder;

class WebsiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Branding
            ['key' => 'org_name', 'value' => 'Yayasan Pendidikan EduVista Nusantara', 'type' => 'text', 'group' => 'branding'],
            ['key' => 'org_tagline', 'value' => 'Membangun Karakter, Mengukir Prestasi, Menembus Masa Depan', 'type' => 'text', 'group' => 'branding'],
            ['key' => 'org_vision', 'value' => 'Menjadi pusat keunggulan pendidikan terintegrasi yang unggul dalam teknologi, berwawasan global, dan berakar pada nilai-nilai integritas serta budi pekerti luhur.', 'type' => 'textarea', 'group' => 'branding'],
            ['key' => 'org_mission', 'value' => "1. Menyelenggarakan pendidikan berkualitas berbasis kurikulum holistik dan teknologi terkini.\n2. Membentuk generasi pembelajar yang berakhlak mulia, adaptif, dan berjiwa kepemimpinan.\n3. Mengembangkan ekosistem belajar yang kolaboratif, inklusif, dan berdaya saing global.", 'type' => 'textarea', 'group' => 'branding'],
            ['key' => 'brand_color_primary', 'value' => '#0e8ce4', 'type' => 'text', 'group' => 'branding'],
            ['key' => 'brand_color_accent', 'value' => '#d97706', 'type' => 'text', 'group' => 'branding'],

            // Contact
            ['key' => 'contact_address', 'value' => 'Jl. Edukasi Terpadu No. 88, Kawasan Pendidikan Cendekia, Jakarta Selatan, 12560', 'type' => 'textarea', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '(021) 7890-1234', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_whatsapp', 'value' => '0812-9876-5432', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'info@eduvista.test', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_operational_hours', 'value' => 'Senin - Jumat: 07.30 - 16.00 WIB | Sabtu: 08.00 - 13.00 WIB', 'type' => 'text', 'group' => 'contact'],

            // Social Media
            ['key' => 'social_facebook', 'value' => 'https://facebook.com/eduvista.official', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com/eduvista.official', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_youtube', 'value' => 'https://youtube.com/@eduvistatv', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_tiktok', 'value' => 'https://tiktok.com/@eduvista.official', 'type' => 'text', 'group' => 'social'],

            // SEO Defaults
            ['key' => 'default_meta_title', 'value' => 'EduVista CMS — Platform Portal Pendidikan Modern Terintegrasi', 'type' => 'text', 'group' => 'seo'],
            ['key' => 'default_meta_description', 'value' => 'Portal resmi Yayasan Pendidikan EduVista Nusantara, menyajikan informasi akademik, profil unit pendidikan, kegiatan sekolah, dan pendaftaran siswa baru online.', 'type' => 'textarea', 'group' => 'seo'],
            ['key' => 'default_robots', 'value' => 'index, follow', 'type' => 'text', 'group' => 'seo'],

            // System
            ['key' => 'maintenance_mode', 'value' => '0', 'type' => 'boolean', 'group' => 'system'],
            ['key' => 'admissions_open', 'value' => '1', 'type' => 'boolean', 'group' => 'system'],
        ];

        foreach ($settings as $setting) {
            WebsiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
