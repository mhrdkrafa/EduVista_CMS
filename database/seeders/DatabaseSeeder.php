<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            RoleAndPermissionSeeder::class,
            WebsiteSettingSeeder::class,
            InstitutionSeeder::class,
            CategorySeeder::class,
            TagSeeder::class,
            PostSeeder::class,
            GallerySeeder::class,
            DocumentSeeder::class,
            AcademicCalendarSeeder::class,
            EventSeeder::class,
            AdmissionSeeder::class,
            MenuSeeder::class,
            HomepageSeeder::class,
        ]);
    }
}
