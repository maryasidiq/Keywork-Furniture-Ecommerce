<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Seed hero banners.
     */
    public function run(): void
    {
        $banners = [
            [
                'title'       => 'Furniture Premium untuk Rumah Impian Anda',
                'subtitle'    => 'Dibuat dengan kayu pilihan terbaik dan craftsmanship profesional. Gratis konsultasi desain interior.',
                'image'       => 'banners/banner-hero-1.jpg',
                'button_text' => 'Lihat Koleksi',
                'url'         => '/produk',
                'order'       => 1,
            ],
            [
                'title'       => 'Custom Furniture Sesuai Kebutuhan',
                'subtitle'    => 'Wujudkan furniture impian Anda dengan desain custom yang unik. Hubungi kami untuk konsultasi gratis.',
                'image'       => 'banners/banner-hero-2.jpg',
                'button_text' => 'Konsultasi Gratis',
                'url'         => '/konsultasi-interior',
                'order'       => 2,
            ],
            [
                'title'       => 'Promo Spesial Furniture Minimalis',
                'subtitle'    => 'Diskon hingga 20% untuk koleksi furniture Scandinavian & minimalis. Periode terbatas!',
                'image'       => 'banners/banner-hero-3.jpg',
                'button_text' => 'Lihat Promo',
                'url'         => '/produk?promo=1',
                'order'       => 3,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::updateOrCreate(
                ['title' => $banner['title']],
                $banner
            );
        }
    }
}
