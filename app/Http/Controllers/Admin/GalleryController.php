<?php
namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar Laravel
use App\Http\Controllers\Controller;
// Mengimpor Model Gallery untuk berinteraksi dengan tabel database galeri
use App\Models\Gallery;
// Mengimpor class Request untuk menangkap data dari form (HTTP Request)
use Illuminate\Http\Request;
// Mengimpor Storage facade untuk mengelola file (upload/hapus gambar)
use Illuminate\Support\Facades\Storage;
// Mengimpor RuntimeException untuk menangani error kustom
use RuntimeException;

class GalleryController extends Controller
{
    /**
     * 1. Menampilkan daftar foto galeri di halaman admin
     */
    public function index()
    {
        // Mengambil semua data galeri, diurutkan dari yang terbaru (latest), lalu mengambil datanya (get)
        $galleries = Gallery::latest()->get();
        
        // Mengirim data galeri ke view 'admin.galleries.index' menggunakan compact
        return view('admin.galleries.index', compact('galleries'));
    }

    /**
     * 2. Menampilkan form untuk menambah foto galeri baru
     */
    public function create()
    {
        // Mengarahkan pengguna ke halaman/view form tambah foto
        return view('admin.galleries.create');
    }

    /**
     * 3. Menyimpan foto baru ke database dan direktori penyimpanan (storage)
     */
    public function store(Request $request)
    {
        // Melakukan validasi data yang dikirim melalui form
        $validated = $request->validate([
            'title' => 'nullable|string|max:255', // Judul opsional (boleh kosong), berupa string, maksimal 255 karakter
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Gambar wajib diisi, format harus jpeg/png/jpg, ukuran maksimal 2MB
        ]);

        // Menyimpan file gambar ke disk 'public' di dalam folder 'images'
        $imagePath = $request->file('image')->store('images', 'public');
        
        // Pengecekan jika proses penyimpanan gagal
        if ($imagePath === false) {
            throw new RuntimeException('Gagal menyimpan foto galeri ke storage.');
        }

        // Menyimpan data ke database melalui Model Gallery
        Gallery::create([
            'title' => $validated['title'] ?? null, // Mengisi judul jika ada, jika tidak isi dengan null
            'image' => $imagePath, // Menyimpan path/lokasi file gambar
        ]);

        // Mengarahkan kembali (redirect) ke halaman index galeri dengan pesan sukses
        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * 4. Menghapus foto galeri dari database sekaligus dari storage
     */
    public function destroy(Gallery $gallery)
    {
        // Membersihkan path gambar (menghapus awalan 'storage/' jika ada) agar sesuai dengan disk public
        $filePath = preg_replace('#^/?storage/#', '', $gallery->image);
        
        // Menghapus file fisik gambar dari storage public
        Storage::disk('public')->delete($filePath);

        // Menghapus data record galeri dari database
        $gallery->delete();

        // Mengarahkan kembali ke halaman index dengan pesan sukses penghapusan
        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}