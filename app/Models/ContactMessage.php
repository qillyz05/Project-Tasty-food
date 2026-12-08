<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk mass assignment (pengisian data secara massal).
     * 
     * @var array<string>
     */
    protected $fillable = [
        'subject', // Subjek pesan dari pengguna
        'name',    // Nama lengkap pengirim pesan
        'email',   // Alamat email pengirim pesan
        'message', // Isi pesan atau pertanyaan
    ];
}