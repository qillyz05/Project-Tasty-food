<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel 'news'.
     */
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id(); // Kolom ID utama (Primary Key)
            $table->string('title'); // Judul berita
            $table->text('content'); // Isi atau teks lengkap berita
            $table->string('image'); // Path atau nama file gambar berita
            $table->boolean('is_main')->default(false); // Status apakah berita utama (highlight) atau bukan
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Membatalkan migrasi (menghapus tabel 'news').
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};