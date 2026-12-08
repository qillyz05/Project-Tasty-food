<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migrasi untuk membuat tabel 'contact_messages'.
     */
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id(); // Kolom ID utama (Primary Key)
            $table->string('subject'); // Subjek atau perihal pesan
            $table->string('name'); // Nama pengirim pesan
            $table->string('email'); // Alamat email pengirim pesan
            $table->text('message'); // Isi pesan atau pertanyaan dari pengguna
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Membatalkan migrasi (menghapus tabel 'contact_messages').
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};