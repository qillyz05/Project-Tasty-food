<?php
namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Gallery;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Menampilkan Halaman Home dengan Data Database
    public function index()
    {
        $mainNews = News::where('is_main', true)->latest()->first();
        $otherNews = News::where('is_main', false)->latest()->take(4)->get();
        $galleries = Gallery::latest()->take(6)->get();

        return view('home', compact('mainNews', 'otherNews', 'galleries'));
    }

    // Menampilkan Halaman Tentang Kami
    public function tentang()
    {
        return view('tentang');
    }

    // Menampilkan Halaman Berita (Opsional jika dibuat terpisah)
    public function berita()
    {
        $mainNews = News::where('is_main', true)->latest()->first();
        $newsList = News::where('is_main', false)->latest()->paginate(8);
        return view('berita', compact('mainNews', 'newsList'));
    }

    // Menampilkan Halaman Galeri (Opsional jika dibuat terpisah)
    public function galeri()
    {
        $galleries = Gallery::latest()->paginate(24);
        return view('galeri', compact('galleries'));
    }

    // Menampilkan Halaman Kontak
    public function kontak()
    {
        return view('kontak');
    }
}