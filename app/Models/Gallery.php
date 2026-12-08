<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk mass assignment.
     * 
     * @var array
     */
    protected $fillable = ['title', 'image'];

    /**
     * Accessor untuk mendapatkan URL gambar, 
     * mendahulukan versi yang sudah di-optimize jika tersedia.
     */
    public function getImageUrlAttribute(): string
    {
        // Membersihkan prefix 'storage/' pada path jika ada
        $path = preg_replace('#^/?storage/#', '', $this->image);

        // Periksa apakah file berada di folder 'images/' dan apakah versi ter-optimize-nya ada
        if (str_starts_with($path, 'images/')) {
            $optimizedPath = 'images/optimized/' . pathinfo(basename($path), PATHINFO_FILENAME) . '.jpg';
            if (is_file(public_path($optimizedPath))) {
                return asset($optimizedPath); // Kembalikan URL aset yang ter-optimize
            }
        }

        // Jika versi optimize tidak ada, gunakan URL storage default
        return Storage::disk('public')->url($path);
    }
}