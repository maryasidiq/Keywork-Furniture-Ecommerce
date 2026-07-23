<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Seed default website settings.
     */
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name',       'value' => 'Keywork Furniture',                               'type' => 'text',     'group' => 'general'],
            ['key' => 'tagline',         'value' => 'Premium Furniture for Your Dream Home',           'type' => 'text',     'group' => 'general'],
            ['key' => 'description',     'value' => 'Keywork Furniture - Produsen furniture kayu premium dengan kualitas terbaik. Custom furniture, interior design, dan konsultasi gratis.', 'type' => 'textarea', 'group' => 'general'],
            ['key' => 'logo',            'value' => null,                                                'type' => 'image',    'group' => 'general'],
            ['key' => 'favicon',         'value' => null,                                                'type' => 'image',    'group' => 'general'],

            // Contact
            ['key' => 'address',         'value' => 'Jl. Raya Furniture No. 88, Jepara, Jawa Tengah 59419', 'type' => 'textarea', 'group' => 'contact'],
            ['key' => 'whatsapp',        'value' => '081234567890',                                     'type' => 'text',     'group' => 'contact'],
            ['key' => 'email',           'value' => 'info@keyworkfurniture.com',                        'type' => 'text',     'group' => 'contact'],
            ['key' => 'phone',           'value' => '(0291) 123-456',                                   'type' => 'text',     'group' => 'contact'],
            ['key' => 'operating_hours', 'value' => 'Senin - Sabtu: 08.00 - 17.00 WIB',                'type' => 'text',     'group' => 'contact'],
            ['key' => 'google_maps',     'value' => 'https://maps.google.com/?q=-6.5880,110.6773',     'type' => 'text',     'group' => 'contact'],

            // Social Media
            ['key' => 'instagram',       'value' => 'https://instagram.com/keyworkfurniture',           'type' => 'text',     'group' => 'social'],
            ['key' => 'facebook',        'value' => 'https://facebook.com/keyworkfurniture',            'type' => 'text',     'group' => 'social'],
            ['key' => 'tiktok',          'value' => 'https://tiktok.com/@keyworkfurniture',             'type' => 'text',     'group' => 'social'],
            ['key' => 'youtube',         'value' => 'https://youtube.com/@keyworkfurniture',            'type' => 'text',     'group' => 'social'],

            // About
            ['key' => 'about_company',   'value' => 'Keywork Furniture adalah perusahaan furniture premium yang berdiri sejak 2010 di Jepara, Jawa Tengah. Kami berkomitmen menghadirkan furniture berkualitas tinggi dengan desain modern dan material terbaik.', 'type' => 'textarea', 'group' => 'about'],
            ['key' => 'vision',          'value' => 'Menjadi perusahaan furniture terdepan di Indonesia yang menghasilkan produk berkualitas internasional dengan sentuhan kearifan lokal.', 'type' => 'textarea', 'group' => 'about'],
            ['key' => 'mission',         'value' => "1. Menghasilkan furniture berkualitas tinggi dengan material terbaik\n2. Memberikan pelayanan terbaik dan konsultasi desain gratis\n3. Berinovasi dalam desain furniture modern\n4. Mendukung kelestarian lingkungan dengan kayu bersertifikat\n5. Memberdayakan pengrajin lokal Jepara", 'type' => 'textarea', 'group' => 'about'],
            ['key' => 'history',         'value' => 'Didirikan pada tahun 2010, Keywork Furniture berawal dari workshop kecil di Jepara yang fokus pada pembuatan furniture kayu jati custom. Seiring berjalannya waktu, kami berkembang menjadi produsen furniture modern dengan showroom di Jakarta dan workshop produksi di Jepara.', 'type' => 'textarea', 'group' => 'about'],
            ['key' => 'company_values',  'value' => '["Kualitas Tanpa Kompromi", "Desain Inovatif", "Pelayanan Prima", "Ramah Lingkungan", "Harga Transparan"]', 'type' => 'json', 'group' => 'about'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
