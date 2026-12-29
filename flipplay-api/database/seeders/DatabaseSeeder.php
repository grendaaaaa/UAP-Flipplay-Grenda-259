<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users (Pengguna & Creator FlipPlay)
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@flipplay.local',
            'role' => 'creator',
            'password' => Hash::make('password123'),
        ]);

        $user2 = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@flipplay.local',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        User::create([
            'name' => 'Demo User',
            'email' => 'demo@flipplay.local',
            'role' => 'user',
            'password' => Hash::make('password123'),
        ]);

        // 2. Seed Katalog Media (25 Judul Film, Serial, Anime & Podcast dengan Poster Resmi API)
        $media1 = Media::create([
            'title' => 'Inception',
            'type' => 'Movie',
            'genre' => 'Sci-Fi / Action',
            'release_year' => 2010,
            'duration_minutes' => 148,
            'rating' => 8.8,
            'description' => 'Seorang pencuri ulung yang menyusup ke alam bawah sadar mimpi diberi misi terbalik: menanamkan sebuah ide ke dalam pikiran targetnya.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_UX600_.jpg',
        ]);

        $media2 = Media::create([
            'title' => 'Interstellar',
            'type' => 'Movie',
            'genre' => 'Sci-Fi / Adventure',
            'release_year' => 2014,
            'duration_minutes' => 169,
            'rating' => 8.7,
            'description' => 'Tim penjelajah luar angkasa menembus lubang cacing melintasi galaksi demi menemukan planet baru bagi kelangsungan hidup umat manusia.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BYzdjMDAxZGItMjI2My00ODA1LTlkNzItOWFjMDU5ZDJlYWY3XkEyXkFqcGc@._V1_UX600_.jpg',
        ]);

        $media3 = Media::create([
            'title' => 'Breaking Bad',
            'type' => 'Series',
            'genre' => 'Crime / Drama',
            'release_year' => 2008,
            'duration_minutes' => 49,
            'rating' => 9.5,
            'description' => 'Seorang guru kimia SMA yang didiagnosis kanker stadium lanjut terjun ke dunia kriminal bawah tanah demi menjamin masa depan keluarganya.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/501/1253519.jpg',
        ]);

        Media::create([
            'title' => 'Attack on Titan',
            'type' => 'Anime',
            'genre' => 'Action / Dark Fantasy',
            'release_year' => 2013,
            'duration_minutes' => 24,
            'rating' => 9.1,
            'description' => 'Setelah tembok pelindung kampung halamannya runtuh oleh serangan Titan raksasa, Eren Jaeger bersumpah merebut kembali kebebasan umat manusia.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/632/1582290.jpg',
        ]);

        Media::create([
            'title' => 'The Joe Rogan Experience',
            'type' => 'Podcast',
            'genre' => 'Talk Show',
            'release_year' => 2009,
            'duration_minutes' => 180,
            'rating' => 8.0,
            'description' => 'Percakapan mendalam berdurasi panjang bersama ilmuwan, sineas, seniman, dan pemikir dari berbagai bidang.',
            'cover_path' => 'https://is1-ssl.mzstatic.com/image/thumb/Podcasts221/v4/ed/2c/28/ed2c28d6-d22d-e888-f961-03c8f0e54998/mza_14998430693762801306.jpg/600x600bb.jpg',
        ]);

        $dune = Media::create([
            'title' => 'Dune: Part Two',
            'type' => 'Movie',
            'genre' => 'Sci-Fi / Epic',
            'release_year' => 2024,
            'duration_minutes' => 166,
            'rating' => 8.6,
            'description' => 'Paul Atreides bersatu dengan suku Fremen di padang pasir Arrakis, menghadapi pilihan antara cinta dan takdir semesta yang hanya bisa ia lihat.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BNTc0YmQxMjEtODI5MC00NjFiLTlkMWUtOGQ5NjFmYWUyZGJhXkEyXkFqcGc@._V1_UX600_.jpg',
        ]);

        Media::create([
            'title' => 'The Dark Knight',
            'type' => 'Movie',
            'genre' => 'Action / Crime',
            'release_year' => 2008,
            'duration_minutes' => 152,
            'rating' => 9.0,
            'description' => 'Saat sosok anarkis bernama Joker menebar kekacauan di Gotham City, Batman menghadapi ujian moral dan psikologis terberat sepanjang hidupnya.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BMTMxNTMwODM0NF5BMl5BanBnXkFtZTcwODAyMTk2Mw@@._V1_UX600_.jpg',
        ]);

        Media::create([
            'title' => 'Oppenheimer',
            'type' => 'Movie',
            'genre' => 'Biography / Drama',
            'release_year' => 2023,
            'duration_minutes' => 180,
            'rating' => 8.4,
            'description' => 'Kisah fisikawan teoritis J. Robert Oppenheimer dan perannya memimpin Proyek Manhattan yang mengubah sejarah dunia selamanya.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BN2JkMDc5MGQtZjg3YS00NmFiLWIyZmQtZTJmNTM5MjVmYTQ4XkEyXkFqcGc@._V1_UX600_.jpg',
        ]);

        Media::create([
            'title' => 'Blade Runner 2049',
            'type' => 'Movie',
            'genre' => 'Sci-Fi / Neo-Noir',
            'release_year' => 2017,
            'duration_minutes' => 164,
            'rating' => 8.1,
            'description' => 'Penemuan rahasia lama membawa seorang Blade Runner muda melacak jejak mantan agen Rick Deckard yang hilang selama tiga puluh tahun.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BNzA1Njg4NzYxOV5BMl5BanBnXkFtZTgwODk5NjU3MzI@._V1_UX600_.jpg',
        ]);

        Media::create([
            'title' => 'Parasite',
            'type' => 'Movie',
            'genre' => 'Thriller / Drama',
            'release_year' => 2019,
            'duration_minutes' => 132,
            'rating' => 8.5,
            'description' => 'Keserakahan dan jurang kelas sosial memicu rangkaian peristiwa tak terduga ketika keluarga miskin perlahan menyusup ke rumah keluarga kaya raya.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BYjk1Y2U4MjQtY2ZiNS00OWQyLWI3MmYtZWUwNmRjYWRiNWNhXkEyXkFqcGc@._V1_UX600_.jpg',
        ]);

        Media::create([
            'title' => 'Top Gun: Maverick',
            'type' => 'Movie',
            'genre' => 'Action / Drama',
            'release_year' => 2022,
            'duration_minutes' => 130,
            'rating' => 8.3,
            'description' => 'Setelah lebih dari tiga puluh tahun mengabdi sebagai pilot tempur terbaik Angkatan Laut, Pete Maverick Mitchell melatih lulusan Top Gun untuk misi berisiko tinggi.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BMDBkZDNjMWEtOTdmMi00NmExLTg5MmMtNTFlYTJlNWY5YTdmXkEyXkFqcGc@._V1_UX600_.jpg',
        ]);

        Media::create([
            'title' => 'Spider-Man: Across the Spider-Verse',
            'type' => 'Movie',
            'genre' => 'Animation / Action',
            'release_year' => 2023,
            'duration_minutes' => 140,
            'rating' => 8.6,
            'description' => 'Miles Morales terlempar melintasi Multiverse dan bertemu tim Spider-People yang bertugas melindungi keberlangsungan seluruh semesta.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BNThiZjA3MjItZGY5Ni00ZmJhLWEwN2EtOTBlYTA4Y2E0M2ZmXkEyXkFqcGc@._V1_UX600_.jpg',
        ]);

        Media::create([
            'title' => 'John Wick: Chapter 4',
            'type' => 'Movie',
            'genre' => 'Action / Thriller',
            'release_year' => 2023,
            'duration_minutes' => 169,
            'rating' => 7.8,
            'description' => 'John Wick menemukan jalan menuju kebebasan dari High Table, namun harus menghadapi musuh baru dengan aliansi mematikan di seluruh dunia.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BY2Q2ZmI5ZjUtNWVhMC00YzJkLTlmYjMtY2RmZDhkNzEzYjZhXkEyXkFqcGc@._V1_UX600_.jpg',
        ]);

        Media::create([
            'title' => 'Stranger Things',
            'type' => 'Series',
            'genre' => 'Sci-Fi / Mystery',
            'release_year' => 2016,
            'duration_minutes' => 55,
            'rating' => 8.7,
            'description' => 'Hilangnya seorang anak laki-laki di kota kecil Hawkins mengungkap eksperimen rahasia pemerintah, kekuatan supernatural, dan dimensi paralel gelap.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/595/1489169.jpg',
        ]);

        Media::create([
            'title' => 'The Last of Us',
            'type' => 'Series',
            'genre' => 'Post-Apocalyptic / Drama',
            'release_year' => 2023,
            'duration_minutes' => 58,
            'rating' => 8.8,
            'description' => 'Dua puluh tahun setelah peradaban modern runtuh, seorang penyintas tangguh ditugaskan mengawal remaja perempuan melintasi Amerika yang hancur.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/563/1409008.jpg',
        ]);

        Media::create([
            'title' => 'Shogun',
            'type' => 'Series',
            'genre' => 'Historical / Drama',
            'release_year' => 2024,
            'duration_minutes' => 60,
            'rating' => 8.9,
            'description' => 'Di Jepang tahun 1600, strategi politik Lord Yoshii Toranaga bertaut dengan kedatangan navigator Inggris di tengah ancaman perang saudara.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/506/1265637.jpg',
        ]);

        Media::create([
            'title' => 'Peaky Blinders',
            'type' => 'Series',
            'genre' => 'Crime / Historical',
            'release_year' => 2013,
            'duration_minutes' => 58,
            'rating' => 8.8,
            'description' => 'Berlatar Birmingham pasca-Perang Dunia I, Thomas Shelby memimpin ambisi keluarga gangster Peaky Blinders menaklukkan kekuasaan kota.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/48/122213.jpg',
        ]);

        Media::create([
            'title' => 'Dark',
            'type' => 'Series',
            'genre' => 'Sci-Fi / Thriller',
            'release_year' => 2017,
            'duration_minutes' => 56,
            'rating' => 8.7,
            'description' => 'Hilangnya dua anak di kota kecil Jerman membuka rahasia empat keluarga dan konspirasi perjalanan waktu yang membentang lintas tiga generasi.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/504/1262352.jpg',
        ]);

        Media::create([
            'title' => 'Squid Game',
            'type' => 'Series',
            'genre' => 'Thriller / Survival',
            'release_year' => 2021,
            'duration_minutes' => 54,
            'rating' => 8.0,
            'description' => 'Ratusan peserta yang terlilit utang menerima undangan misterius untuk berkompetisi dalam permainan masa kecil berhadiah miliaran won dengan taruhan nyawa.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/576/1440521.jpg',
        ]);

        $frieren = Media::create([
            'title' => "Frieren: Beyond Journey's End",
            'type' => 'Anime',
            'genre' => 'Adventure / Fantasy',
            'release_year' => 2023,
            'duration_minutes' => 24,
            'rating' => 9.3,
            'description' => 'Setelah mengalahkan Raja Iblis, penyihir elf Frieren memulai perjalanan baru untuk memahami makna waktu, kenangan, dan kehidupan manusia.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/479/1198409.jpg',
        ]);

        Media::create([
            'title' => 'Jujutsu Kaisen',
            'type' => 'Anime',
            'genre' => 'Action / Supernatural',
            'release_year' => 2020,
            'duration_minutes' => 24,
            'rating' => 8.6,
            'description' => 'Yuji Itadori bergabung dengan sekolah penyihir Jujutsu demi memburu energi kutukan dan menanggung kekuatan berbahaya Raja Kutukan.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/608/1521905.jpg',
        ]);

        Media::create([
            'title' => 'Spirited Away',
            'type' => 'Anime',
            'genre' => 'Fantasy / Animation',
            'release_year' => 2001,
            'duration_minutes' => 125,
            'rating' => 8.6,
            'description' => 'Chihiro tersesat ke dunia para roh dan harus bekerja di pemandian mistis demi menyelamatkan kedua orang tuanya dan pulang ke dunia manusia.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BNTEyNmEwOWUtYzkyOC00ZTQ4LTllZmUtMjk0Y2YwOGUzYjRiXkEyXkFqcGc@._V1_UX600_.jpg',
        ]);

        Media::create([
            'title' => 'Cyberpunk: Edgerunners',
            'type' => 'Anime',
            'genre' => 'Sci-Fi / Action',
            'release_year' => 2022,
            'duration_minutes' => 24,
            'rating' => 8.5,
            'description' => 'Di tengah gemerlap dystopia Night City yang terobsesi modifikasi tubuh, seorang anak jalanan memilih jalan berbahaya menjadi Edgerunner.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/498/1246519.jpg',
        ]);

        Media::create([
            'title' => 'Demon Slayer: Kimetsu no Yaiba',
            'type' => 'Anime',
            'genre' => 'Action / Fantasy',
            'release_year' => 2019,
            'duration_minutes' => 24,
            'rating' => 8.6,
            'description' => 'Setelah keluarganya diserang iblis dan adiknya berubah menjadi iblis, Tanjiro Kamado berjuang menjadi pembasmi iblis demi menemukan obatnya.',
            'cover_path' => 'https://m.media-amazon.com/images/M/MV5BMWU1OGEwNmQtNGM3MS00YTYyLThmYmMtN2FjYzQzNzNmNTE0XkEyXkFqcGc@._V1_UX600_.jpg',
        ]);

        Media::create([
            'title' => 'Death Note',
            'type' => 'Anime',
            'genre' => 'Mystery / Psychological',
            'release_year' => 2006,
            'duration_minutes' => 23,
            'rating' => 8.9,
            'description' => 'Seorang siswa jenius menemukan buku catatan supranatural yang mampu mencabut nyawa siapa saja yang namanya ditulis di dalamnya, memicu duel kecerdasan dengan detektif L.',
            'cover_path' => 'https://static.tvmaze.com/uploads/images/original_untouched/499/1249019.jpg',
        ]);

        // 3. Hubungkan media ke koleksi pengguna Siti (Hanya role 'user', Creator tidak mengoleksi)
        $user2->media()->attach($media2->id, [
            'status' => 'completed',
            'notes' => 'Soundtrack Hans Zimmer sangat emosional.',
            'personal_rating' => 9,
        ]);

        $user2->media()->attach($media3->id, [
            'status' => 'completed',
            'notes' => 'Masterpiece drama televisi sepanjang masa.',
            'personal_rating' => 10,
        ]);

        $user2->media()->attach($dune->id, [
            'status' => 'watching',
            'notes' => 'Sinematografi gurun Arrakis luar biasa megah.',
            'personal_rating' => 9,
        ]);

        $user2->media()->attach($frieren->id, [
            'status' => 'watching',
            'notes' => 'Tenang, puitis, dan animasinya memukau.',
            'personal_rating' => 10,
        ]);
    }
}
