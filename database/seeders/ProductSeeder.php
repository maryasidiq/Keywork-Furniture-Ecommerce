<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Color;
use App\Models\Material;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed sample furniture products.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $materials  = Material::pluck('id', 'name');
        $colors     = Color::pluck('id', 'name');

        $products = [
            // === Sofa & Kursi Tamu ===
            [
                'name'              => 'Sofa Minimalis Skandinavia 3 Seater',
                'sku'               => 'KW-SOF-001',
                'category'          => 'Sofa & Kursi Tamu',
                'material'          => 'Kayu Pinus',
                'price'             => 8500000,
                'promo_price'       => 7650000,
                'short_description' => 'Sofa 3 seater dengan desain Skandinavia, bantal busa premium, dan rangka kayu pinus solid.',
                'description'       => '<p>Sofa Minimalis Skandinavia 3 Seater hadir dengan desain clean dan modern yang cocok untuk ruang tamu minimalis Anda. Dibuat dengan rangka kayu pinus solid yang kokoh dan bantal busa densitas tinggi untuk kenyamanan optimal.</p><p>Dilengkapi dengan kain upholstery premium yang mudah dibersihkan dan tahan lama. Kaki kayu ekspos memberikan sentuhan Scandinavian yang khas.</p>',
                'specifications'    => ['Rangka' => 'Kayu Pinus Solid', 'Bantal' => 'Busa Densitas Tinggi D32', 'Kain' => 'Polyester Premium Anti Noda', 'Kaki' => 'Kayu Natural Lacquer', 'Garansi' => '2 Tahun'],
                'dimensions'        => '200 x 85 x 80 cm',
                'weight'            => 45.00,
                'is_featured'       => true,
                'is_best_seller'    => true,
                'colors'            => ['Cream', 'Grey Ash', 'Natural Oak'],
            ],
            [
                'name'              => 'Sofa L Shape Modern Industrial',
                'sku'               => 'KW-SOF-002',
                'category'          => 'Sofa & Kursi Tamu',
                'material'          => 'Kombinasi',
                'price'             => 12500000,
                'promo_price'       => null,
                'short_description' => 'Sofa L-shape dengan rangka besi dan bantal kulit sintetis premium.',
                'description'       => '<p>Sofa L Shape Modern Industrial menggabungkan kekuatan rangka besi powder coating dengan kenyamanan bantal kulit sintetis PU grade A. Desain industrial modern yang cocok untuk ruang tamu luas.</p>',
                'specifications'    => ['Rangka' => 'Besi Hollow Powder Coating', 'Bantal' => 'Busa HR + Dacron', 'Kain' => 'PU Leather Grade A', 'Garansi' => '3 Tahun'],
                'dimensions'        => '270 x 180 x 85 cm',
                'weight'            => 72.00,
                'is_featured'       => true,
                'is_best_seller'    => false,
                'colors'            => ['Ebony Black', 'Rustic Brown', 'Grey Ash'],
            ],

            // === Meja Makan ===
            [
                'name'              => 'Meja Makan Jati Solid 6 Kursi',
                'sku'               => 'KW-MJM-001',
                'category'          => 'Meja Makan',
                'material'          => 'Kayu Jati',
                'price'             => 15000000,
                'promo_price'       => 13500000,
                'short_description' => 'Meja makan kayu jati grade A solid untuk 6 orang dengan finishing natural.',
                'description'       => '<p>Meja Makan Jati Solid 6 Kursi dibuat dari kayu jati grade A pilihan dengan serat alami yang indah. Finishing natural melamine memberikan perlindungan optimal sekaligus mempertahankan keindahan alami kayu jati.</p><p>Desain kokoh dan elegan, cocok untuk momen kebersamaan keluarga Anda.</p>',
                'specifications'    => ['Material' => 'Kayu Jati Grade A Solid', 'Finishing' => 'Natural Melamine', 'Kapasitas' => '6 Orang', 'Ketebalan Top' => '3 cm', 'Garansi' => '5 Tahun'],
                'dimensions'        => '180 x 90 x 75 cm',
                'weight'            => 65.00,
                'is_featured'       => true,
                'is_best_seller'    => true,
                'colors'            => ['Teak', 'Natural Oak', 'Walnut'],
            ],
            [
                'name'              => 'Meja Makan Industrial Live Edge',
                'sku'               => 'KW-MJM-002',
                'category'          => 'Meja Makan',
                'material'          => 'Kombinasi',
                'price'             => 9800000,
                'promo_price'       => null,
                'short_description' => 'Meja makan live edge dengan kaki besi industrial.',
                'description'       => '<p>Meja makan dengan top kayu suar live edge yang unik, setiap meja memiliki serat dan bentuk yang berbeda. Dikombinasikan dengan kaki besi industrial powder coating hitam.</p>',
                'specifications'    => ['Top' => 'Kayu Suar / Trembesi Live Edge', 'Kaki' => 'Besi Industrial Powder Coating', 'Finishing' => 'Natural Clear Coat', 'Garansi' => '3 Tahun'],
                'dimensions'        => '200 x 80-95 x 75 cm',
                'weight'            => 55.00,
                'is_featured'       => false,
                'is_best_seller'    => false,
                'colors'            => ['Natural Oak', 'Walnut'],
            ],

            // === Kursi Makan ===
            [
                'name'              => 'Kursi Makan Kayu Minimalis',
                'sku'               => 'KW-KRM-001',
                'category'          => 'Kursi Makan',
                'material'          => 'Kayu Jati',
                'price'             => 1200000,
                'promo_price'       => null,
                'short_description' => 'Kursi makan kayu jati minimalis dengan sandaran ergonomis.',
                'description'       => '<p>Kursi makan dengan desain minimalis dari kayu jati solid. Sandaran ergonomis memberikan kenyamanan saat makan bersama keluarga.</p>',
                'specifications'    => ['Material' => 'Kayu Jati Solid', 'Finishing' => 'Melamine', 'Berat Maks' => '120 kg', 'Garansi' => '2 Tahun'],
                'dimensions'        => '45 x 50 x 85 cm',
                'weight'            => 5.50,
                'is_featured'       => false,
                'is_best_seller'    => true,
                'colors'            => ['Teak', 'Walnut', 'Ebony Black'],
            ],

            // === Tempat Tidur ===
            [
                'name'              => 'Tempat Tidur Minimalis Queen Size',
                'sku'               => 'KW-BED-001',
                'category'          => 'Tempat Tidur',
                'material'          => 'Kayu Jati',
                'price'             => 7500000,
                'promo_price'       => 6750000,
                'short_description' => 'Tempat tidur queen size kayu jati dengan headboard minimalis dan storage.',
                'description'       => '<p>Tempat Tidur Minimalis Queen Size dari kayu jati solid dengan desain headboard panel yang elegan. Dilengkapi dengan laci penyimpanan di bawah untuk efisiensi ruang.</p>',
                'specifications'    => ['Material' => 'Kayu Jati Grade A', 'Ukuran Kasur' => '160 x 200 cm (Queen)', 'Storage' => '2 Laci Besar', 'Finishing' => 'Natural Doff', 'Garansi' => '5 Tahun'],
                'dimensions'        => '170 x 210 x 100 cm',
                'weight'            => 80.00,
                'is_featured'       => true,
                'is_best_seller'    => false,
                'colors'            => ['Teak', 'Walnut', 'Mahogany'],
            ],
            [
                'name'              => 'Tempat Tidur King Size Premium',
                'sku'               => 'KW-BED-002',
                'category'          => 'Tempat Tidur',
                'material'          => 'Kayu Mahoni',
                'price'             => 12000000,
                'promo_price'       => null,
                'short_description' => 'Tempat tidur king size mahoni dengan headboard upholstery.',
                'description'       => '<p>Tempat Tidur King Size Premium dari kayu mahoni dengan headboard upholstery fabric premium. Desain mewah dan kokoh untuk tidur berkualitas.</p>',
                'specifications'    => ['Material' => 'Kayu Mahoni Solid', 'Ukuran Kasur' => '180 x 200 cm (King)', 'Headboard' => 'Upholstery Fabric Premium', 'Finishing' => 'Dark Stain Lacquer', 'Garansi' => '5 Tahun'],
                'dimensions'        => '190 x 215 x 120 cm',
                'weight'            => 95.00,
                'is_featured'       => false,
                'is_best_seller'    => false,
                'colors'            => ['Mahogany', 'Espresso', 'Walnut'],
            ],

            // === Lemari Pakaian ===
            [
                'name'              => 'Lemari Pakaian 3 Pintu Sliding',
                'sku'               => 'KW-LMR-001',
                'category'          => 'Lemari Pakaian',
                'material'          => 'Plywood',
                'price'             => 8900000,
                'promo_price'       => null,
                'short_description' => 'Lemari 3 pintu sliding door dengan cermin dan hanging rod.',
                'description'       => '<p>Lemari Pakaian 3 Pintu Sliding dengan pintu geser yang hemat ruang. Dilengkapi cermin full body, hanging rod, dan rak bertingkat untuk organisasi pakaian yang rapi.</p>',
                'specifications'    => ['Material' => 'Plywood 18mm HPL', 'Pintu' => '3 Pintu Sliding + 1 Cermin', 'Interior' => 'Hanging Rod + Rak 5 Tingkat', 'Hardware' => 'Rel Sliding Heavy Duty', 'Garansi' => '3 Tahun'],
                'dimensions'        => '240 x 60 x 220 cm',
                'weight'            => 120.00,
                'is_featured'       => false,
                'is_best_seller'    => true,
                'colors'            => ['White Wash', 'Natural Oak', 'Walnut'],
            ],

            // === Meja Kerja ===
            [
                'name'              => 'Meja Kerja Minimalis Standing Desk',
                'sku'               => 'KW-DSK-001',
                'category'          => 'Meja Kerja',
                'material'          => 'Kombinasi',
                'price'             => 3500000,
                'promo_price'       => 2975000,
                'short_description' => 'Standing desk adjustable dengan top kayu dan rangka besi.',
                'description'       => '<p>Meja Kerja Standing Desk dengan mekanisme adjustable height manual. Top kayu pinus solid dengan rangka besi powder coating yang kokoh.</p>',
                'specifications'    => ['Top' => 'Kayu Pinus Solid 2.5cm', 'Rangka' => 'Besi Powder Coating', 'Height' => 'Adjustable 72-110 cm', 'Kabel Management' => 'Tersedia', 'Garansi' => '2 Tahun'],
                'dimensions'        => '120 x 60 x 72-110 cm',
                'weight'            => 28.00,
                'is_featured'       => true,
                'is_best_seller'    => false,
                'colors'            => ['Natural Oak', 'Walnut', 'Honey Pine'],
            ],

            // === Rak & Bookshelf ===
            [
                'name'              => 'Rak Buku Industrial 5 Tingkat',
                'sku'               => 'KW-RAK-001',
                'category'          => 'Rak & Bookshelf',
                'material'          => 'Kombinasi',
                'price'             => 2800000,
                'promo_price'       => null,
                'short_description' => 'Rak buku industrial 5 tingkat dengan rangka besi dan rak kayu.',
                'description'       => '<p>Rak Buku Industrial 5 Tingkat dengan desain open shelf yang modern. Kombinasi rangka besi hitam dan rak kayu pinus memberikan nuansa industrial yang khas.</p>',
                'specifications'    => ['Rangka' => 'Besi Hollow 3x3cm Powder Coating', 'Rak' => 'Kayu Pinus 2cm', 'Tingkat' => '5 Tingkat', 'Beban Maks' => '15 kg per tingkat', 'Garansi' => '2 Tahun'],
                'dimensions'        => '80 x 30 x 180 cm',
                'weight'            => 22.00,
                'is_featured'       => false,
                'is_best_seller'    => false,
                'colors'            => ['Natural Oak', 'Ebony Black', 'Rustic Brown'],
            ],

            // === Meja TV ===
            [
                'name'              => 'Meja TV Minimalis Scandinavian',
                'sku'               => 'KW-MTV-001',
                'category'          => 'Meja TV & Console',
                'material'          => 'Kayu Pinus',
                'price'             => 3200000,
                'promo_price'       => null,
                'short_description' => 'Meja TV Scandinavian dengan 2 laci dan rak terbuka.',
                'description'       => '<p>Meja TV Minimalis Scandinavian dari kayu pinus dengan desain clean. Dilengkapi 2 laci dan rak terbuka untuk perangkat elektronik.</p>',
                'specifications'    => ['Material' => 'Kayu Pinus Solid', 'Storage' => '2 Laci + 2 Rak Terbuka', 'Finishing' => 'Natural Lacquer', 'TV Maks' => '65 inch', 'Garansi' => '2 Tahun'],
                'dimensions'        => '150 x 40 x 50 cm',
                'weight'            => 25.00,
                'is_featured'       => false,
                'is_best_seller'    => false,
                'colors'            => ['Natural Oak', 'White Wash', 'Honey Pine'],
            ],

            // === Nakas ===
            [
                'name'              => 'Nakas Minimalis 2 Laci',
                'sku'               => 'KW-NKS-001',
                'category'          => 'Nakas & Side Table',
                'material'          => 'Kayu Mindi',
                'price'             => 1500000,
                'promo_price'       => 1275000,
                'short_description' => 'Nakas minimalis 2 laci dengan handle brass.',
                'description'       => '<p>Nakas Minimalis 2 Laci dari kayu mindi solid dengan handle brass yang elegan. Ukuran compact cocok untuk samping tempat tidur.</p>',
                'specifications'    => ['Material' => 'Kayu Mindi Solid', 'Laci' => '2 Laci dengan Handle Brass', 'Finishing' => 'Natural Semi Gloss', 'Garansi' => '2 Tahun'],
                'dimensions'        => '45 x 40 x 55 cm',
                'weight'            => 12.00,
                'is_featured'       => false,
                'is_best_seller'    => true,
                'colors'            => ['Natural Oak', 'Walnut', 'Teak'],
            ],
        ];

        foreach ($products as $productData) {
            $colorNames = $productData['colors'] ?? [];
            unset($productData['colors']);

            // Map category and material names to IDs
            $productData['category_id'] = $categories[$productData['category']] ?? null;
            $productData['material_id'] = $materials[$productData['material']] ?? null;
            unset($productData['category'], $productData['material']);

            $product = Product::updateOrCreate(
                ['sku' => $productData['sku']],
                $productData
            );

            // Sync colors
            $colorIds = collect($colorNames)
                ->map(fn ($name) => $colors[$name] ?? null)
                ->filter()
                ->values()
                ->toArray();

            $product->colors()->sync($colorIds);
        }
    }
}
