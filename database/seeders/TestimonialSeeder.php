<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Seed sample testimonials.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name'        => 'Budi Santoso',
                'job'         => 'Pengusaha',
                'rating'      => 5,
                'testimonial' => 'Kualitas furniture dari Keywork Furniture sangat luar biasa. Meja makan jati yang saya pesan sangat kokoh dan finishing-nya sempurna. Keluarga saya sangat puas!',
                'order'       => 1,
            ],
            [
                'name'        => 'Sari Dewi Rahayu',
                'job'         => 'Interior Designer',
                'rating'      => 5,
                'testimonial' => 'Sebagai interior designer, saya sangat selektif dalam memilih vendor furniture. Keywork Furniture selalu konsisten menghasilkan produk berkualitas tinggi dengan harga kompetitif. Sudah 3 tahun menjadi partner terpercaya kami.',
                'order'       => 2,
            ],
            [
                'name'        => 'Ahmad Rizky Pratama',
                'job'         => 'Arsitek',
                'rating'      => 5,                                                                                                                                                                                                                                                         
                'testimonial' => 'Pelayanan custom furniture-nya excellent! Tim Keywork sangat responsif dan bisa mengerjakan desain khusus sesuai kebutuhan proyek saya. Waktu pengerjaan juga tepat waktu.',
                'order'       => 3,
            ],
            [                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       
                'name'        => 'Linda Kusuma',
                'job'         => 'Ibu Rumah Tangga',
                'rating'      => 4,
                'testimonial' => 'Sofa Scandinavian yang saya beli sangat nyaman dan desainnya cantik banget! Teman-teman yang berkunjung selalu memuji. Pengiriman cepat dan aman.',
                'order'       => 4,
            ],
            [
                'name'        => 'Hendro Wibowo',
                'job'         => 'Manager HRD',
                'rating'      => 5,
                'testimonial' => 'Kami memesan 50 set meja kerja untuk kantor baru. Prosesnya mudah, harga bersaing, dan kualitas sangat memuaskan. Pasti akan order lagi untuk cabang berikutnya.',
                'order'       => 5,
            ],
            [
                'name'        => 'Putri Anggraini',
                'job'         => 'Pemilik Cafe',
                'rating'      => 5,
                'testimonial' => 'Furniture industrial untuk cafe saya terlihat sangat premium. Banyak pengunjung yang bertanya dari mana furniture-nya. Terima kasih Keywork!',
                'order'       => 6,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial
            );
        }
    }
}
