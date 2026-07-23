<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    /**
     * Seed furniture color options.
     */
    public function run(): void
    {
        $colors = [
            ['name' => 'Natural Oak',     'hex_code' => '#C4A86B'],
            ['name' => 'Walnut',          'hex_code' => '#5C4033'],
            ['name' => 'Mahogany',        'hex_code' => '#C04000'],
            ['name' => 'Teak',            'hex_code' => '#B88A5E'],
            ['name' => 'Ebony Black',     'hex_code' => '#2C2C2C'],
            ['name' => 'White Wash',      'hex_code' => '#F5F5F0'],
            ['name' => 'Grey Ash',        'hex_code' => '#9E9E9E'],
            ['name' => 'Honey Pine',      'hex_code' => '#D4A937'],
            ['name' => 'Cream',           'hex_code' => '#FFFDD0'],
            ['name' => 'Rustic Brown',    'hex_code' => '#8B6914'],
            ['name' => 'Cherry',          'hex_code' => '#9B1B30'],
            ['name' => 'Espresso',        'hex_code' => '#3C1414'],
        ];

        foreach ($colors as $color) {
            Color::updateOrCreate(
                ['name' => $color['name']],
                $color
            );
        }
    }
}
