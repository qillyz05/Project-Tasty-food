<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class News extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk mass assignment.
     * 
     * @var array
     */
    protected $fillable = ['title', 'content', 'image', 'is_main'];

    /**
     * Accessor untuk membersihkan prefix 'storage/' dari path gambar.
     */
    public function getImagePathAttribute(): string
    {
        return preg_replace('#^/?storage/#', '', $this->image);
    }

    /**
     * Accessor untuk mendapatkan URL gambar, 
     * menangani pengecekan versi ter-optimize atau direktori publik.
     */
    public function getImageUrlAttribute(): string
    {
        // Jika gambar disimpan dengan awalan 'public/'
        if (str_starts_with($this->image, 'public/')) {
            $publicPath = substr($this->image, strlen('public/'));
            
            // Periksa apakah ada versi gambar yang sudah di-optimize
            if (str_starts_with($publicPath, 'images/')) {
                $optimizedPath = 'images/optimized/' . pathinfo(basename($publicPath), PATHINFO_FILENAME) . '.jpg';
                if (is_file(public_path($optimizedPath))) {
                    return asset($optimizedPath);
                }
            }

            return asset($publicPath);
        }

        // Jika bukan aset publik langsung, ambil dari URL storage disk
        return Storage::disk('public')->url($this->image_path);
    }

    /**
     * Accessor untuk memeriksa apakah gambar bertipe aset publik (diawali 'public/').
     */
    public function getIsPublicAssetAttribute(): bool
    {
        return str_starts_with($this->image, 'public/');
    }
}