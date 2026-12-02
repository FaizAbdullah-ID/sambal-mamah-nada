<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Schema;

class KatalogController extends Controller
{
    public function index()
    {
        if (Schema::hasTable('products')) {
            $produk = Product::aktif()->get()->map(function ($p) {
                return [
                    'nama' => $p->nama,
                    'slug' => $p->slug,
                    'kategori' => $p->kategori,
                    'berat' => $p->berat,
                    'deskripsi' => $p->deskripsi,
                    'rasa' => $p->rasa,
                    'daya_tahan_segel' => $p->daya_tahan_segel,
                    'daya_tahan_buka' => $p->daya_tahan_buka,
                    'saran_penyajian' => $p->saran_penyajian,
                    'harga' => $p->harga,
                    'harga_formatted' => $p->harga_formatted,
                    'best_seller' => $p->best_seller,
                    'badge' => $p->badge,
                    'badge_class' => $p->badge_class,
                    'aktif' => $p->aktif,
                    'gambar' => $p->gambar_url,
                    'shopee_url' => $p->shopee_url,
                ];
            })->toArray();

            return view('katalog', compact('produk'));
        }

        // Fallback ke config/sambal.php jika tabel belum dimigrasi
        $semuaProduk = config('sambal.produk', []);
        $produk = array_values(array_filter($semuaProduk, fn($p) => !empty($p['aktif'])));

        return view('katalog', compact('produk'));
    }
}
