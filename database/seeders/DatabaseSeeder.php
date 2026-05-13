<?php

namespace Database\Seeders;

use App\Models\Menu;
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
        // Users
        User::updateOrCreate(
            ['email' => 'admin@kantin.com'],
            [
                'name' => 'Admin Kantin',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'role' => 'pembeli',
            ]
        );

        // Sample menus (gambar path disesuaikan dengan file yang ada di public/images/menus)
        Menu::updateOrCreate(
            ['nama_menu' => 'Nasi Goreng Spesial'],
            [
                'harga' => 18000,
                'kategori' => 'Makanan',
                'gambar' => 'images/menus/nasi_goreng.jpg',
                'deskripsi' => 'Nasi goreng dengan telur, sayuran segar, dan rasa yang sempurna. Dihidangkan dengan telur mata sapi.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Mie Ayam'],
            [
                'harga' => 15000,
                'kategori' => 'Makanan',
                'gambar' => 'images/menus/mie_ayam.jpg',
                'deskripsi' => 'Mie kuning lembut dengan potongan ayam, kuah gurih, dan aneka sayuran. Dilengkapi dengan telur rebus.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Soto Ayam'],
            [
                'harga' => 16000,
                'kategori' => 'Makanan',
                'gambar' => 'images/menus/soto_ayam.jpg',
                'deskripsi' => 'Sup tradisional dengan ayam tender, kunyit, dan rempah-rempah pilihan. Nikmat dan hangat.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Bakso Kuah'],
            [
                'harga' => 17000,
                'kategori' => 'Makanan',
                'gambar' => 'images/menus/bakso_kuah.jpg',
                'deskripsi' => 'Bakso daging sapi berkualitas dalam kuah kaldu yang gurih dan nikmat. Disajikan dengan mie atau bihun.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Teh Manis Dingin'],
            [
                'harga' => 5000,
                'kategori' => 'Minuman',
                'gambar' => 'images/menus/es_teh.jpg',
                'deskripsi' => 'Teh dingin yang menyegarkan dengan manisan gula kelapa. Sempurna untuk menemani makan siang Anda.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Es Jeruk'],
            [
                'harga' => 6000,
                'kategori' => 'Minuman',
                'gambar' => 'images/menus/es_jeruk.jpg',
                'deskripsi' => 'Minuman segar dari perasan jeruk asli dengan es batu dan sedikit gula. Menyegarkan dan menyehat.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Jus Mangga'],
            [
                'harga' => 8000,
                'kategori' => 'Minuman',
                'gambar' => 'images/menus/juz_mangga.jpg',
                'deskripsi' => 'Jus mangga segar dari buah mangga pilihan. Kaya akan vitamin dan sangat menyegarkan.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Kopi Hitam'],
            [
                'harga' => 7000,
                'kategori' => 'Minuman',
                'gambar' => 'images/menus/kopi_hitam.jpg',
                'deskripsi' => 'Kopi hitam panas yang kuat dan nikmat. Biji kopi pilihan yang diseduh dengan sempurna.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Pisang Goreng'],
            [
                'harga' => 8000,
                'kategori' => 'Cemilan',
                'gambar' => 'images/menus/pisang_goreng.jpg',
                'deskripsi' => 'Pisang goreng dengan adonan tepung tipis yang renyah. Diolesi madu dan taburan gula halus.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Lumpia Goreng'],
            [
                'harga' => 10000,
                'kategori' => 'Cemilan',
                'gambar' => 'images/menus/lumpia_goreng.jpg',
                'deskripsi' => 'Lumpia renyah berisi rebung dan daging. Dihidangkan dengan saus manis untuk teman cemilan.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Kue Lapis'],
            [
                'harga' => 12000,
                'kategori' => 'Cemilan',
                'gambar' => 'images/menus/kue_lapis.jpg',
                'deskripsi' => 'Kue lapis tradisional dengan berbagai warna dan rasa. Tekstur lembut dan lezat di lidah.',
            ]
        );

        Menu::updateOrCreate(
            ['nama_menu' => 'Donat Glazur'],
            [
                'harga' => 9000,
                'kategori' => 'Cemilan',
                'gambar' => 'images/menus/donat.jpg',
                'deskripsi' => 'Donat empuk dengan lapisan glazur manis. Tersedia dalam berbagai pilihan rasa.',
            ]
        );
    }
}

