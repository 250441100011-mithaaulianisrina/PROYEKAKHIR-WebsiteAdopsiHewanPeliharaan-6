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
            RolePermissionSeeder::class,
            UserAccountSeeder::class,
            MemberSeeder::class,
            AnimalCategorySeeder::class,
            PartnerSeeder::class,
            AnimalSeeder::class,
            CustomAnimalAnnouncementSeeder::class,
            ArticleSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
