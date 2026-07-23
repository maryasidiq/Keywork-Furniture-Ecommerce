<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     *
     * Order matters: base tables first, then tables with foreign keys.
     */
    public function run(): void
    {
        $this->call([
            // 1. Admin user
            UserSeeder::class,

            // 2. Base lookup tables (no foreign keys)
            CategorySeeder::class,
            MaterialSeeder::class,
            ColorSeeder::class,

            // 3. Products (depends on categories, materials, colors)
            ProductSeeder::class,

            // 4. Content tables
            PortfolioSeeder::class,
            ArticleSeeder::class,          // includes ArticleCategory & Tag seeders
            TestimonialSeeder::class,
            FaqSeeder::class,
            TeamSeeder::class,
            PartnerSeeder::class,
            CertificateSeeder::class,
            BannerSeeder::class,
            PromoSeeder::class,

            // 5. System
            SettingSeeder::class,
        ]);
    }
}
