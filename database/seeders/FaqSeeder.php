<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Seed frequently asked questions.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Apakah Keywork Furniture menerima pesanan custom?',
                'answer'   => 'Ya, kami menerima pesanan custom sesuai kebutuhan Anda. Silakan hubungi kami melalui WhatsApp atau isi form Konsultasi Interior untuk mendiskusikan desain dan ukuran yang Anda inginkan.',
                'order'    => 1,
            ],
            [
                'question' => 'Berapa lama waktu pengerjaan furniture custom?',
                'answer'   => 'Waktu pengerjaan tergantung pada tingkat kompleksitas dan jumlah pesanan. Umumnya furniture custom memerlukan waktu 2-6 minggu. Kami akan memberikan estimasi waktu yang akurat setelah konsultasi.',
                'order'    => 2,
            ],
            [
                'question' => 'Apakah ada garansi untuk produk furniture?',
                'answer'   => 'Ya, semua produk kami memiliki garansi 2-5 tahun tergantung jenis produk. Garansi mencakup kerusakan struktural dan cacat produksi. Kerusakan akibat pemakaian tidak termasuk dalam garansi.',
                'order'    => 3,
            ],
            [
                'question' => 'Apakah tersedia layanan pengiriman dan pemasangan?',
                'answer'   => 'Ya, kami menyediakan layanan pengiriman dan pemasangan ke seluruh area Jabodetabek. Untuk wilayah di luar Jabodetabek, kami menggunakan jasa ekspedisi terpercaya. Biaya disesuaikan dengan lokasi dan ukuran barang.',
                'order'    => 4,
            ],
            [
                'question' => 'Material kayu apa saja yang digunakan?',
                'answer'   => 'Kami menggunakan berbagai jenis kayu berkualitas seperti kayu jati grade A, mahoni, pinus, dan mindi. Semua kayu yang kami gunakan telah melalui proses kiln dry (pengeringan oven) untuk mencegah pemuaian dan penyusutan.',
                'order'    => 5,
            ],
            [
                'question' => 'Bagaimana cara pemesanan di Keywork Furniture?',
                'answer'   => 'Anda bisa memesan melalui WhatsApp dengan klik tombol "Pesan Sekarang" di halaman produk. Untuk pesanan custom, silakan isi form Request Penawaran atau Konsultasi Interior. Tim kami akan menghubungi Anda dalam 1x24 jam.',
                'order'    => 6,
            ],
            [
                'question' => 'Apakah bisa melihat showroom langsung?',
                'answer'   => 'Ya, kami memiliki showroom yang bisa Anda kunjungi. Silakan hubungi kami terlebih dahulu melalui WhatsApp untuk membuat janji kunjungan. Alamat lengkap tersedia di halaman Kontak.',
                'order'    => 7,
            ],
            [
                'question' => 'Metode pembayaran apa saja yang tersedia?',
                'answer'   => 'Kami menerima pembayaran melalui transfer bank (BCA, Mandiri, BNI, BRI), serta pembayaran cash di showroom. Untuk pesanan custom, kami menerapkan sistem DP 50% di awal dan pelunasan sebelum pengiriman.',
                'order'    => 8,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                $faq
            );
        }
    }
}
