<?php

namespace Database\Seeders;

// Mengimpor Model News agar seeder dapat berinteraksi dengan tabel database
use App\Models\News;
// Mengimpor class dasar Seeder dari Laravel
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Jalankan database seeds.
     */
    public function run(): void
    {
        // Pengecekan: Jika tabel News sudah memiliki data, 
        // hentikan eksekusi agar data tidak dimasukkan dua kali (duplikat).
        if (News::exists()) {
            return;
        }

        // Daftar data artikel dummy yang akan dimasukkan ke dalam database
        $articles = [
            [
                'title' => 'Apa Saja Makanan Khas Nusantara?',
                'content' => 'Ragam kuliner Nusantara hadir dengan bahan, rasa, dan cara penyajian yang beragam...',
                'image' => 'public/images/eiliv-aceron-ZuIDLSz3XLg-unsplash.jpg',
                'is_main' => true, // Menandakan artikel ini sebagai berita utama
            ],
            [
                'title' => 'Inspirasi Sajian Bersama',
                'content' => 'Ide makanan untuk melengkapi waktu berkumpul dan berbagi cerita...',
                'image' => 'public/images/luisa-brimble-HvXEbkcXjSk-unsplash.jpg',
                'is_main' => false,
            ],
            // ... artikel lainnya ...
            [
                'title' => 'Inspirasi Makanan Segar',
                'content' => 'Pilihan sajian segar untuk menemani berbagai momen di rumah.',
                'image' => 'public/images/brooke-lark-1Rm9GLHV0UA-unsplash.jpg',
                'is_main' => false,
            ],
        ];

        // Melakukan perulangan (looping) pada setiap data artikel di dalam array
        foreach ($articles as $article) {
            // Menyimpan data artikel satu per satu ke dalam tabel database melalui Model News
            News::create($article);
        }
    }
}