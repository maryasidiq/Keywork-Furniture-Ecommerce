<?php

namespace Database\Seeders;

use App\Models\Certificate;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    /**
     * Seed company certificates.
     */
    public function run(): void
    {
        $certificates = [
            ['name' => 'ISO 9001:2015 Quality Management',   'description' => 'Sertifikasi sistem manajemen mutu internasional.',         'order' => 1],
            ['name' => 'FSC Certified Wood',                  'description' => 'Sertifikasi kayu dari hutan yang dikelola secara bertanggung jawab.', 'order' => 2],
            ['name' => 'SNI Furniture Standard',              'description' => 'Memenuhi Standar Nasional Indonesia untuk produk furniture.',  'order' => 3],
            ['name' => 'SVLK Legalitas Kayu',                'description' => 'Sistem Verifikasi Legalitas Kayu dari Kementerian LHK.',     'order' => 4],
        ];

        foreach ($certificates as $cert) {
            Certificate::updateOrCreate(['name' => $cert['name']], $cert);
        }
    }
}
