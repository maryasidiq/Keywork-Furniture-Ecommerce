<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    /**
     * Seed company partners.
     */
    public function run(): void
    {
        $partners = [
            ['name' => 'Perhutani',               'url' => 'https://perhutani.co.id',       'order' => 1],
            ['name' => 'Dulux Paint',              'url' => 'https://dulux.co.id',           'order' => 2],
            ['name' => 'Hafele Hardware',           'url' => 'https://hafele.co.id',          'order' => 3],
            ['name' => 'Blum Fitting',             'url' => 'https://blum.com',              'order' => 4],
            ['name' => 'Taco HPL',                 'url' => 'https://tfrgroup.com',          'order' => 5],
            ['name' => 'Propan Finishing',          'url' => 'https://propanraya.com',        'order' => 6],
        ];

        foreach ($partners as $partner) {
            Partner::updateOrCreate(['name' => $partner['name']], $partner);
        }
    }
}
