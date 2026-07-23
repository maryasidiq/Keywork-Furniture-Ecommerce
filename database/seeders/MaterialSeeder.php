<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Seed furniture materials.
     */
    public function run(): void
    {
        $materials = [
            ['name' => 'Kayu Jati',       'description' => 'Kayu jati grade A yang tahan lama dan memiliki serat alami yang indah. Cocok untuk furniture premium.'],
            ['name' => 'Kayu Mahoni',      'description' => 'Kayu mahoni solid dengan warna kemerahan yang elegan. Mudah diukir dan tahan lama.'],
            ['name' => 'Kayu Pinus',       'description' => 'Kayu pinus Scandinavian yang ringan, berwarna terang, dan ramah lingkungan.'],
            ['name' => 'Kayu Mindi',       'description' => 'Kayu mindi lokal berkualitas dengan harga terjangkau dan serat yang menarik.'],
            ['name' => 'Plywood',          'description' => 'Plywood grade furniture dengan finishing halus. Ringan, kuat, dan stabil.'],
            ['name' => 'MDF',              'description' => 'Medium Density Fibreboard untuk finishing sempurna dengan permukaan halus.'],
            ['name' => 'Particle Board',   'description' => 'Particle board laminasi HPL untuk furniture dengan harga ekonomis.'],
            ['name' => 'Rotan',            'description' => 'Rotan alami Indonesia yang fleksibel dan memberikan nuansa tropis.'],
            ['name' => 'Besi & Metal',     'description' => 'Rangka besi hollow dan metal powder coating untuk gaya industrial.'],
            ['name' => 'Kombinasi',        'description' => 'Kombinasi material kayu, metal, dan material lainnya untuk desain unik.'],
        ];

        foreach ($materials as $material) {
            Material::updateOrCreate(
                ['name' => $material['name']],
                $material
            );
        }
    }
}
