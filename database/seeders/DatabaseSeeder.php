<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (Book::count() > 0) {
            return;
        }

        User::create([
            'name' => 'Admin Resensia',
            'email' => 'admin@resensia.test',
            'email_verified_at' => now(),
            'password' => 'password',
            'role' => 'admin',
        ]);

        $member = User::create([
            'name' => 'Member Resensia',
            'email' => 'member@resensia.test',
            'email_verified_at' => now(),
            'password' => 'password',
            'role' => 'member',
        ]);

        $members = collect([
            ['name' => 'Sari Wulandari', 'email' => 'sari@resensia.test'],
            ['name' => 'Bagas Pratama', 'email' => 'bagas@resensia.test'],
            ['name' => 'Nadia Kusuma', 'email' => 'nadia@resensia.test'],
        ])->map(fn (array $member) => User::create([
            ...$member,
            'email_verified_at' => now(),
            'password' => 'password',
        ]));

        $books = [
            [
                'title' => 'Laskar Pelangi',
                'slug' => 'laskar-pelangi',
                'author' => 'Andrea Hirata',
                'published_year' => 2005,
                'synopsis' => 'Sepuluh anak Belitung bersekolah di SD Muhammadiyah yang hampir roboh. Persahabatan, keterbatasan, dan mimpi mereka tumbuh di bawah bimbingan Bu Mus dan Pak Harfan. Kisah ini merayakan kegigihan anak-anak yang tak pernah berhenti berharap.',
            ],
            [
                'title' => 'Bumi Manusia',
                'slug' => 'bumi-manusia',
                'author' => 'Pramoedya Ananta Toer',
                'published_year' => 1980,
                'synopsis' => 'Minke, pemuda pribumi terpelajar, jatuh cinta pada Annelies, putri Nyai Ontosoroh. Di balik romansa itu, kolonialisme Hindia Belanda menyingkap wajahnya yang paling kejam. Novel pertama Tetralogi Buru ini mempertanyakan arti merdeka.',
            ],
            [
                'title' => 'Cantik Itu Luka',
                'slug' => 'cantik-itu-luka',
                'author' => 'Eka Kurniawan',
                'published_year' => 2002,
                'synopsis' => 'Dewi Ayu, perempuan cantik di zaman kolonial, menjalani hidup yang penuh luka dan kekerasan. Kisahnya merentang lintas generasi, dari masa perang sampai Orde Baru. Eka Kurniawan menulis sejarah Indonesia sebagai dongeng yang gelap dan memikat.',
            ],
            [
                'title' => 'Pulang',
                'slug' => 'pulang',
                'author' => 'Leila S. Chudori',
                'published_year' => 2012,
                'synopsis' => 'Dimas Suryo, eksil politik 1965, pulang ke Indonesia setelah 32 tahun di Paris. Ia mencari jejak keluarganya dan menghadapi luka yang belum selesai. Novel ini menelisik harga kesetiaan pada prinsip dan tanah air.',
            ],
            [
                'title' => 'Perahu Kertas',
                'slug' => 'perahu-kertas',
                'author' => 'Dee Lestari',
                'published_year' => 2009,
                'synopsis' => 'Keenan dan Kugy bertemu di Bandung dan berbagi mimpi yang tak biasa. Persahabatan mereka tumbuh menjadi cinta yang harus melewati jarak, waktu, dan pilihan hidup. Kisah ringan tentang menemukan jalan pulang pada diri sendiri.',
            ],
            [
                'title' => 'The Hobbit',
                'slug' => 'the-hobbit',
                'author' => 'J.R.R. Tolkien',
                'published_year' => 1937,
                'synopsis' => 'Bilbo Baggins, hobbit yang nyaman dengan hidupnya, terbawa petualangan bersama Gandalf dan tiga belas kurcaci. Mereka mengejar harta di Gunung Lonely dan menghadapi naga Smaug. Perjalanan kecil ini mengubah Bilbo selamanya.',
            ],
            [
                'title' => '1984',
                'slug' => '1984',
                'author' => 'George Orwell',
                'published_year' => 1949,
                'synopsis' => 'Winston Smith hidup di Oceania, dunia di mana Big Brother mengawasi setiap gerak dan pikiran. Ia mencoba memberontak lewat cinta dan catatan rahasia. Novel distopia ini tetap relevan sebagai peringatan tentang kekuasaan totaliter.',
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'slug' => 'to-kill-a-mockingbird',
                'author' => 'Harper Lee',
                'published_year' => 1960,
                'synopsis' => 'Scout Finch tumbuh di Maycomb, kota kecil Alabama, pada 1930-an. Ayahnya, Atticus, membela seorang pria kulit hitam yang dituduh tanpa bukti. Dari mata seorang anak, novel ini menunjukkan ketidakadilan dan keberanian moral.',
            ],
            [
                'title' => 'The Great Gatsby',
                'slug' => 'the-great-gatsby',
                'author' => 'F. Scott Fitzgerald',
                'published_year' => 1925,
                'synopsis' => 'Jay Gatsby menggelar pesta mewah untuk menarik perhatian Daisy Buchanan, cinta masa lalunya. Di balik gemerlap Long Island, tersimpan obsesi dan ilusi tentang masa lalu. Fitzgerald menulis potret Amerika yang cantik dan getir.',
            ],
            [
                'title' => 'Norwegian Wood',
                'slug' => 'norwegian-wood',
                'author' => 'Haruki Murakami',
                'published_year' => 1987,
                'synopsis' => 'Toru Watanabe mengenang masa mudanya di Tokyo pada akhir 1960-an. Persahabatan dan cintanya pada Naoko dan Midori membentuk lanskap kesepian yang lembut. Murakami menulis tentang kehilangan, ingatan, dan tumbuh dewasa.',
            ],
        ];

        foreach ($books as $data) {
            $cover = fopen(database_path("seeders/covers/{$data['slug']}.jpg"), 'rb');

            if ($cover === false) {
                throw new \RuntimeException("Cover file for {$data['slug']} is missing.");
            }

            Book::create([
                ...$data,
                'cover_blob' => $cover,
                'cover_mime' => 'image/jpeg',
            ]);

            fclose($cover);
        }

        $reviewers = $members->push($member)->values();

        $reviews = [
            [0, 0, 5, 'Buku ini mengingatkan saya pada masa sekolah yang penuh keterbatasan tetapi juga penuh harapan. Anak-anaknya terasa nyata dan hangat.'],
            [1, 1, 5, 'Pramoedya menulis dengan kemarahan yang tenang. Setiap halaman membuat saya memikirkan ulang arti merdeka.'],
            [2, 2, 4, 'Gelap dan memikat. Eka Kurniawan berhasil membuat sejarah terasa seperti dongeng yang tidak ingin saya lepaskan.'],
            [3, 3, 4, 'Kisah pulang yang tidak pernah benar-benar selesai. Bagian tentang keluarga dan pengasingan paling menyentuh.'],
            [4, 0, 3, 'Ringan dan manis, cocok untuk akhir pekan. Konfliknya sederhana, tetapi tokoh-tokohnya mudah disukai.'],
            [5, 1, 4, 'Petualangan klasik yang masih menyenangkan dibaca sekarang. Humor Bilbo membuat perjalanan terasa hidup.'],
            [6, 2, 5, 'Mencekam dan tetap relevan. Saya membaca ulang beberapa bagian karena terlalu dekat dengan kenyataan.'],
            [7, 3, 3, 'Pelan di awal, tetapi pesannya tentang keberanian moral terasa kuat. Atticus adalah sosok yang sulit dilupakan.'],
            [9, 0, 2, 'Suasananya indah, tetapi saya kesulitan terhubung dengan tokoh-tokohnya. Bagi saya, ini bukan Murakami terbaik.'],
        ];

        foreach ($reviews as [$bookIndex, $reviewerIndex, $rating, $body]) {
            Review::create([
                'book_id' => Book::where('slug', $books[$bookIndex]['slug'])->value('id'),
                'user_id' => $reviewers[$reviewerIndex]->id,
                'rating' => $rating,
                'body' => $body,
            ]);
        }
    }
}
