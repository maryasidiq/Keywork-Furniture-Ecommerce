<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Seed blog article categories, tags, and articles.
     */
    public function run(): void
    {
        // === Article Categories ===
        $categories = [
            ['name' => 'Tips & Trik', 'status' => true],
            ['name' => 'Inspirasi Desain', 'status' => true],
            ['name' => 'Perawatan Furniture', 'status' => true],
            ['name' => 'Berita & Event', 'status' => true],
        ];

        foreach ($categories as $cat) {
            ArticleCategory::updateOrCreate(['name' => $cat['name']], $cat);
        }

        $catIds = ArticleCategory::pluck('id', 'name');

        // === Tags ===
        $tagNames = ['Minimalis', 'Scandinavian', 'Industrial', 'Interior', 'Kayu Jati', 'Ruang Tamu', 'Kamar Tidur', 'Dapur', 'Tips', 'DIY'];

        foreach ($tagNames as $name) {
            Tag::updateOrCreate(['name' => $name]);
        }

        $tagIds = Tag::pluck('id', 'name');

        // === Articles ===
        $articles = [
            [
                'article_category_id' => $catIds['Tips & Trik'],
                'title'               => '10 Tips Memilih Furniture Kayu Berkualitas untuk Rumah Anda',
                'content'             => '<h2>Panduan Lengkap Memilih Furniture Kayu</h2><p>Memilih furniture kayu yang berkualitas tidak hanya tentang tampilan, tetapi juga durabilitas dan nilai investasi jangka panjang. Berikut 10 tips yang perlu Anda perhatikan:</p><h3>1. Periksa Jenis Kayu</h3><p>Kayu jati dan mahoni dikenal sebagai kayu premium yang tahan lama. Pastikan Anda mengetahui jenis kayu yang digunakan sebelum membeli.</p><h3>2. Cek Konstruksi Sambungan</h3><p>Furniture berkualitas menggunakan sambungan mortise dan tenon, bukan hanya paku atau sekrup. Ini menentukan kekuatan furniture.</p><h3>3. Perhatikan Finishing</h3><p>Finishing yang baik melindungi kayu dari kelembaban dan serangga. Pilih finishing melamine atau lacquer yang tahan lama.</p><h3>4. Rasakan Bobot</h3><p>Furniture kayu solid umumnya lebih berat. Jika terlalu ringan, mungkin menggunakan kayu olahan.</p><h3>5. Periksa Serat Kayu</h3><p>Serat kayu asli memiliki pola tidak beraturan. Serat yang terlalu sempurna bisa jadi laminasi cetak.</p>',
                'author'              => 'Admin Keywork',
                'meta_title'          => 'Tips Memilih Furniture Kayu Berkualitas - Keywork Furniture',
                'meta_description'    => 'Panduan lengkap memilih furniture kayu berkualitas untuk rumah Anda. Pelajari cara membedakan kayu asli dan tips perawatan.',
                'status'              => true,
                'published_at'        => now()->subDays(5),
                'tags'                => ['Kayu Jati', 'Tips', 'Interior'],
            ],
            [
                'article_category_id' => $catIds['Inspirasi Desain'],
                'title'               => 'Tren Desain Interior Minimalis 2025: Furniture yang Wajib Dimiliki',
                'content'             => '<h2>Desain Interior Minimalis 2025</h2><p>Tahun 2025 membawa tren desain interior yang menggabungkan fungsionalitas dengan estetika. Konsep "less is more" tetap menjadi prinsip utama, namun dengan sentuhan warmth dan personal touch.</p><h3>Warna Netral dengan Aksen Natural</h3><p>Warna-warna earth tone seperti cream, beige, dan sage green mendominasi palet warna interior 2025. Dikombinasikan dengan material natural seperti kayu dan rotan.</p><h3>Furniture Multifungsi</h3><p>Sofa bed, meja kerja lipat, dan storage bench menjadi pilihan cerdas untuk optimalisasi ruang.</p><h3>Material Sustainable</h3><p>Kesadaran lingkungan mendorong penggunaan kayu bersertifikat, bambu, dan material recycled dalam pembuatan furniture.</p>',
                'author'              => 'Admin Keywork',
                'meta_title'          => 'Tren Interior Minimalis 2025 - Keywork Furniture',
                'meta_description'    => 'Temukan tren desain interior minimalis 2025 dan furniture yang wajib dimiliki untuk ruangan modern Anda.',
                'status'              => true,
                'published_at'        => now()->subDays(10),
                'tags'                => ['Minimalis', 'Interior', 'Scandinavian'],
            ],
            [
                'article_category_id' => $catIds['Perawatan Furniture'],
                'title'               => 'Cara Merawat Furniture Kayu Jati Agar Tahan Puluhan Tahun',
                'content'             => '<h2>Panduan Perawatan Furniture Kayu Jati</h2><p>Kayu jati dikenal sebagai material furniture terbaik berkat ketahanannya terhadap cuaca, serangga, dan kelembaban. Namun, perawatan yang tepat dapat memperpanjang usia furniture jati Anda.</p><h3>Pembersihan Rutin</h3><p>Bersihkan furniture jati dengan kain microfiber lembab setiap minggu. Hindari penggunaan deterjen keras yang dapat merusak finishing.</p><h3>Poles Berkala</h3><p>Gunakan furniture polish berbahan dasar beeswax setiap 3-6 bulan untuk menjaga kilau dan kelembaban kayu.</p><h3>Hindari Sinar Matahari Langsung</h3><p>Paparan sinar UV berlebihan dapat membuat warna kayu jati memudar. Gunakan tirai atau posisikan furniture jauh dari jendela.</p>',
                'author'              => 'Admin Keywork',
                'meta_title'          => 'Cara Merawat Furniture Kayu Jati - Keywork Furniture',
                'meta_description'    => 'Pelajari cara merawat furniture kayu jati agar tetap awet dan indah selama puluhan tahun.',
                'status'              => true,
                'published_at'        => now()->subDays(15),
                'tags'                => ['Kayu Jati', 'Tips', 'DIY'],
            ],
            [
                'article_category_id' => $catIds['Inspirasi Desain'],
                'title'               => 'Inspirasi Desain Ruang Tamu Industrial Modern untuk Rumah Anda',
                'content'             => '<h2>Gaya Industrial Modern</h2><p>Desain industrial modern menggabungkan elemen raw dan unfinished dengan sentuhan modern yang bersih. Berikut inspirasi untuk ruang tamu industrial Anda.</p><h3>Material Kunci</h3><p>Kombinasi besi, kayu reclaimed, dan beton ekspos menjadi ciri khas gaya ini.</p><h3>Color Palette</h3><p>Warna gelap seperti charcoal, navy, dan rust dikombinasikan dengan aksen metalik.</p>',
                'author'              => 'Admin Keywork',
                'meta_title'          => 'Desain Ruang Tamu Industrial Modern - Keywork Furniture',
                'meta_description'    => 'Inspirasi desain ruang tamu industrial modern. Tips memilih furniture dan dekorasi yang tepat.',
                'status'              => true,
                'published_at'        => now()->subDays(20),
                'tags'                => ['Industrial', 'Ruang Tamu', 'Interior'],
            ],
        ];

        foreach ($articles as $articleData) {
            $articleTags = $articleData['tags'] ?? [];
            unset($articleData['tags']);

            $article = Article::updateOrCreate(
                ['title' => $articleData['title']],
                $articleData
            );

            $syncTagIds = collect($articleTags)
                ->map(fn ($name) => $tagIds[$name] ?? null)
                ->filter()
                ->values()
                ->toArray();

            $article->tags()->sync($syncTagIds);
        }
    }
}
