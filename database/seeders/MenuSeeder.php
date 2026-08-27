<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Primary Navigation Menu
        $primaryMenu = Menu::updateOrCreate(
            ['location' => 'primary'],
            ['name' => 'Menu Navigasi Utama', 'is_active' => true]
        );

        $primaryItems = [
            ['label' => 'Beranda', 'url' => '/', 'sort_order' => 1],
            ['label' => 'Tentang Kami', 'url' => '/about', 'sort_order' => 2],
            ['label' => 'Unit Pendidikan', 'url' => '/institutions', 'sort_order' => 3],
            ['label' => 'Berita & Info', 'url' => '/news', 'sort_order' => 4],
            ['label' => 'Galeri', 'url' => '/gallery', 'sort_order' => 5],
            ['label' => 'Dokumen', 'url' => '/documents', 'sort_order' => 6],
            ['label' => 'Kontak', 'url' => '/contact', 'sort_order' => 7],
        ];

        foreach ($primaryItems as $item) {
            MenuItem::updateOrCreate(
                ['menu_id' => $primaryMenu->id, 'label' => $item['label']],
                [
                    'url' => $item['url'],
                    'target' => '_self',
                    'is_active' => true,
                    'sort_order' => $item['sort_order'],
                ]
            );
        }

        // 2. Footer Menu
        $footerMenu = Menu::updateOrCreate(
            ['location' => 'footer'],
            ['name' => 'Menu Footer', 'is_active' => true]
        );

        $footerItems = [
            ['label' => 'Pendaftaran PMB', 'url' => '/admissions', 'sort_order' => 1],
            ['label' => 'Kalender Akademik', 'url' => '/academic-calendar', 'sort_order' => 2],
            ['label' => 'Agenda & Kegiatan', 'url' => '/events', 'sort_order' => 3],
            ['label' => 'Unduhan Panduan', 'url' => '/documents', 'sort_order' => 4],
            ['label' => 'Pusat Bantuan', 'url' => '/contact', 'sort_order' => 5],
        ];

        foreach ($footerItems as $item) {
            MenuItem::updateOrCreate(
                ['menu_id' => $footerMenu->id, 'label' => $item['label']],
                [
                    'url' => $item['url'],
                    'target' => '_self',
                    'is_active' => true,
                    'sort_order' => $item['sort_order'],
                ]
            );
        }
    }
}
