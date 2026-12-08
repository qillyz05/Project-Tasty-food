<?php

namespace App\Http\Controllers;

// Mengimpor Model ContactMessage untuk berinteraksi dengan tabel pesan kontak di database
use App\Models\ContactMessage;
// Mengimpor class RedirectResponse untuk menentukan tipe kembalian method berupa redirect
use Illuminate\Http\RedirectResponse;
// Mengimpor class Request untuk menangkap data HTTP dari form
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    /**
     * Menyimpan pesan kontak yang dikirim oleh pengguna dari halaman kontak.
     */
    public function store(Request $request): RedirectResponse
    {
        // Melakukan validasi data input dari form kontak
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],      // Subjek wajib diisi, berupa string, maksimal 255 karakter
            'name' => ['required', 'string', 'max:255'],         // Nama pengirim wajib diisi, berupa string, maksimal 255 karakter
            'email' => ['required', 'email', 'max:255'],         // Email pengirim wajib diisi, format harus email valid, max 255 karakter
            'message' => ['required', 'string', 'max:10000'],    // Isi pesan wajib diisi, berupa string, maksimal 10.000 karakter
        ]);

        // Menyimpan data yang sudah divalidasi ke dalam tabel database melalui Model ContactMessage
        ContactMessage::create($validated);

        // Mengarahkan kembali pengguna ke halaman route('kontak') 
        // beserta membawa flash message (pesan sukses) untuk ditampilkan di view
        return redirect()
            ->route('kontak')
            ->with('success', 'Pesan Anda berhasil dikirim. Terima kasih sudah menghubungi kami.');
    }
}