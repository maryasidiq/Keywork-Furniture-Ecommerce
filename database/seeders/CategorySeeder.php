<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Seed furniture categories.
     */
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'Sofa & Kursi Tamu',
                'description' => 'Koleksi sofa dan kursi tamu modern untuk ruang keluarga Anda. Tersedia dalam berbagai gaya dari minimalis hingga klasik.',
                'order'       => 1,
            ],
            [
                'name'        => 'Meja Makan',
                'description' => 'Meja makan kayu solid dengan desain elegan. Cocok untuk keluarga kecil hingga besar.',
                'order'       => 2,
            ],
            [
                'name'        => 'Kursi Makan',
                'description' => 'Kursi makan ergonomis dengan material berkualitas tinggi dan desain yang nyaman.',
                'order'       => 3,
            ],
            [
                'name'        => 'Tempat Tidur',
                'description' => 'Tempat tidur premium dari kayu pilihan dengan desain modern dan kokoh.',
                'order'       => 4,
            ],
            [
                'name'        => 'Lemari Pakaian',
                'description' => 'Lemari pakaian dengan kapasitas besar dan finishing premium. Tersedia model sliding dan swing door.',
                'order'       => 5,
            ],
            [
                'name'        => 'Meja Kerja',
                'description' => 'Meja kerja dan meja kantor untuk produktivitas maksimal. Desain minimalis dan fungsional.',
                'order'       => 6,
            ],
            [
                'name'        => 'Rak & Bookshelf',
                'description' => 'Rak buku dan display shelf dengan desain industrial dan Scandinavian.',
                'order'       => 7,
            ],
            [
                'name'        => 'Kitchen Set',
                'description' => 'Kitchen set custom dengan material tahan air dan desain modern. Cocok untuk dapur minimalis.',
                'order'       => 8,
            ],
            [
                'name'        => 'Meja TV & Console',
                'description' => 'Meja TV dan console table dengan desain modern minimalis dan penyimpanan tersembunyi.',
                'order'       => 9,
            ],
            [
                'name'        => 'Nakas & Side Table',
                'description' => 'Nakas dan meja samping tempat tidur dengan berbagai ukuran dan finishing.',
                'order'       => 10,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
