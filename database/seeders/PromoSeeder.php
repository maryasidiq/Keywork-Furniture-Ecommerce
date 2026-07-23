<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    /**
     * Seed sample promos.
     */
    public function run(): void
    {
        $promos = [
            [
                'title'       => 'Diskon 15% Furniture Scandinavian',
                'description' => 'Dapatkan diskon 15% untuk seluruh koleksi furniture Scandinavian. Berlaku untuk pembelian online maupun di showroom.',
                'start_date'  => now()->subDays(5),
                'end_date'    => now()->addDays(25),
            ],
            [
                'title'       => 'Free Ongkir Jabodetabek',
                'description' => 'Gratis biaya pengiriman dan pemasangan untuk area Jabodetabek. Minimum pembelian Rp 5.000.000.',
                'start_date'  => now()->subDays(10),
                'end_date'    => now()->addDays(20),
            ],
            [
                'title'       => 'Paket Kamar Tidur Hemat',
                'description' => 'Beli 1 set kamar tidur (tempat tidur + lemari + nakas x2) dengan harga paket spesial. Hemat hingga Rp 3.000.000.',
                'start_date'  => now(),
                'end_date'    => now()->addDays(30),
            ],
        ];

        foreach ($promos as $promo) {
            Promo::updateOrCreate(
                ['title' => $promo['title']],
                $promo
            );
        }
    }
}
