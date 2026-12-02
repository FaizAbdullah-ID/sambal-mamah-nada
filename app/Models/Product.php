<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'slug', 'kategori', 'berat', 'deskripsi', 'rasa',
        'daya_tahan_segel', 'daya_tahan_buka', 'saran_penyajian',
        'harga', 'best_seller', 'badge', 'badge_class', 'aktif',
        'gambar', 'shopee_url', 'stok',
    ];

    protected $casts = [
        'best_seller' => 'boolean',
        'aktif'       => 'boolean',
        'harga'       => 'integer',
    ];

    public function getHargaFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return Storage::url($this->gambar);
        }
        return asset('images/products/' . $this->slug . '.svg');
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }
}
