<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Seed sample portfolio projects.
     */
    public function run(): void
    {
        $portfolios = [
            [
                'name'        => 'Interior Rumah Modern Minimalis BSD City',
                'category'    => 'Residential',
                'location'    => 'BSD City, Tangerang Selatan',
                'year'        => 2025,
                'client'      => 'Bpk. Ahmad Fauzi',
                'description' => 'Proyek furnishing lengkap untuk rumah modern minimalis 2 lantai di BSD City. Meliputi custom kitchen set, lemari pakaian built-in, meja makan jati solid, dan seluruh furniture ruang tamu.',
                'order'       => 1,
            ],
            [
                'name'        => 'Office Furniture Startup Tech Jakarta',
                'category'    => 'Commercial',
                'location'    => 'SCBD, Jakarta Selatan',
                'year'        => 2025,
                'client'      => 'PT. Digital Nusantara',
                'description' => 'Pengadaan furniture kantor untuk startup teknologi. Standing desk adjustable, kursi ergonomis, meja meeting custom, dan storage cabinet untuk 50 karyawan.',
                'order'       => 2,
            ],
            [
                'name'        => 'Villa Resort Furniture Bali',
                'category'    => 'Hospitality',
                'location'    => 'Ubud, Bali',
                'year'        => 2024,
                'client'      => 'Ubud Harmony Villa',
                'description' => 'Custom furniture untuk 15 unit villa resort di Ubud. Menggunakan kayu jati recycled dan rotan lokal dengan desain tropical modern.',
                'order'       => 3,
            ],
            [
                'name'        => 'Apartemen Full Furnished Alam Sutera',
                'category'    => 'Residential',
                'location'    => 'Alam Sutera, Tangerang',
                'year'        => 2024,
                'client'      => 'Ibu Sarah Wijaya',
                'description' => 'Full furnished apartemen tipe 2BR. Kitchen set minimalis, wardrobe sliding, tempat tidur storage, dan TV cabinet Scandinavian.',
                'order'       => 4,
            ],
            [
                'name'        => 'Cafe & Restaurant Interior Bandung',
                'category'    => 'Commercial',
                'location'    => 'Dago, Bandung',
                'year'        => 2024,
                'client'      => 'Kopi Nusantara Cafe',
                'description' => 'Furniture custom untuk cafe bergaya industrial. Meja bar live edge, kursi rotan, booth sofa, dan rak display kayu pinus.',
                'order'       => 5,
            ],
        ];

        foreach ($portfolios as $portfolio) {
            Portfolio::updateOrCreate(
                ['name' => $portfolio['name']],
                $portfolio
            );
        }
    }
}
