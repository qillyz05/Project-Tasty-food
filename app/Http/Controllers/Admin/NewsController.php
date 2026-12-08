<?php

namespace App\Http\Controllers\Admin;

// Mengimpor Controller dasar Laravel
use App\Http\Controllers\Controller;
// Mengimpor Model News untuk berinteraksi dengan tabel database berita
use App\Models\News;
// Mengimpor class Request untuk menangkap data HTTP dari form
use Illuminate\Http\Request;
// Mengimpor Storage facade untuk mengelola file gambar di storage
use Illuminate\Support\Facades\Storage;
// Mengimpor DB facade untuk menjalankan transaksi database (database transactions)
use Illuminate\Support\Facades\DB;
// Mengimpor RuntimeException untuk menangani error kustom
use RuntimeException;

class NewsController extends Controller
{
    /**
     * 1. Menampilkan daftar semua berita di halaman admin.
     */
    public function index()
    {
        // Mengambil semua data berita diurutkan dari yang terbaru (latest)
        $news = News::latest()->get();
        
        // Mengirim data berita ke view 'admin.news.index' menggunakan compact
        return view('admin.news.index', compact('news'));
    }

    /**
     * 2. Menampilkan form untuk membuat/menambah berita baru.
     */
    public function create()
    {
        // Mengarahkan pengguna ke halaman form tambah berita
        return view('admin.news.create');
    }

    /**
     * 3. Menyimpan berita baru ke dalam database dan file gambar ke storage.
     */
    public function store(Request $request)
    {
        // Melakukan validasi data yang dikirim dari form tambah berita
        $validated = $request->validate([
            'title' => 'required|string|max:255',      // Judul wajib diisi, maksimal 255 karakter
            'content' => 'required|string',            // Konten berita wajib diisi
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Gambar wajib, format tertentu, max 2MB
            'is_main' => 'nullable|boolean',           // Status berita utama (true/false)
        ]);

        // Menyimpan file gambar yang diunggah ke disk 'public' di dalam folder 'images'
        $imagePath = $request->file('image')->store('images', 'public');
        
        // Pengecekan jika proses penyimpanan file gambar gagal
        if ($imagePath === false) {
            throw new RuntimeException('Gagal menyimpan foto berita ke storage.');
        }

        // Menggunakan blok try-catch untuk menangani potensi error saat proses database
        try {
            // Memulai transaksi database (agar data dan logika sinkron, jika ada error di tengah, dibatalkan)
            DB::transaction(function () use ($validated, $imagePath, $request) {
                // Jika berita ini diset sebagai berita utama (is_main = true)...
                if ($request->boolean('is_main')) {
                    // Ubah semua berita utama yang sudah ada sebelumnya menjadi false (hanya boleh ada 1 berita utama)
                    News::where('is_main', true)->update(['is_main' => false]);
                }

                // Membuat record/baris data baru di tabel database melalui Model News
                News::create([
                    'title' => $validated['title'],
                    'content' => $validated['content'],
                    'image' => $imagePath,
                    'is_main' => $request->boolean('is_main'),
                ]);
            });
        } catch (\Throwable $exception) {
            // Jika terjadi error pada database, hapus file gambar yang terlanjur di-upload demi kebersihan storage
            Storage::disk('public')->delete($imagePath);
            throw $exception; // Lanjutkan melempar error
        }

        // Mengarahkan kembali ke halaman index berita dengan pesan sukses
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * 4. Menampilkan form untuk mengedit berita yang sudah ada.
     */
    public function edit(News $news)
    {
        // Mengirim data berita yang ingin diedit (menggunakan Route Model Binding) ke view edit
        return view('admin.news.edit', compact('news'));
    }

    /**
     * 5. Memperbarui data berita yang sudah ada di database dan storage.
     */
    public function update(Request $request, News $news)
    {
        // Melakukan validasi data pada saat proses edit (gambar bersifat opsional/boleh kosong jika tidak diganti)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_main' => 'nullable|boolean',
        ]);

        // Menyiapkan variabel jalur gambar lama dan baru
        $imagePath = $news->image_path;
        $previousImagePath = $imagePath;
        $newImagePath = null;

        // Cek apakah pengguna mengunggah gambar baru saat mengedit
        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('images', 'public');
            if ($newImagePath === false) {
                throw new RuntimeException('Gagal menyimpan foto berita ke storage.');
            }
            $imagePath = $newImagePath; // Gunakan path gambar baru
        }

        try {
            // Memulai transaksi database untuk proses pembaruan data
            DB::transaction(function () use ($validated, $imagePath, $news, $request) {
                // Jika berita ini diubah menjadi berita utama
                if ($request->boolean('is_main')) {
                    // Set berita utama lain (selain berita yang sedang diedit ini) menjadi false
                    News::where('is_main', true)
                        ->where('id', '!=', $news->getKey())
                        ->update(['is_main' => false]);
                }

                // Memperbarui data berita di database
                $news->update([
                    'title' => $validated['title'],
                    'content' => $validated['content'],
                    'image' => $imagePath,
                    'is_main' => $request->boolean('is_main'),
                ]);
            });
        } catch (\Throwable $exception) {
            // Jika transaksi database gagal dan gambar baru sempat terunggah, hapus gambar baru tersebut
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }
            throw $exception;
        }

        // Jika gambar baru berhasil disimpan dan bukan merupakan asset publik bawaan, hapus gambar lama dari storage
        if ($newImagePath !== null && !$news->is_public_asset) {
            Storage::disk('public')->delete($previousImagePath);
        }

        // Mengarahkan kembali ke halaman index berita dengan pesan sukses pembaruan
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * 6. Menghapus data berita dari database dan file gambarnya dari storage.
     */
    public function destroy(News $news)
    {
        // Menghapus data berita dari database terlebih dahulu
        $news->delete();
        
        // Jika file gambar bukan merupakan asset publik bawaan, hapus file fisik gambarnya dari storage
        if (!$news->is_public_asset) {
            Storage::disk('public')->delete($news->image_path);
        }

        // Mengarahkan kembali ke halaman index berita dengan pesan sukses penghapusan
        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}