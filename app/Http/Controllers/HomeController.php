<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        if (Schema::hasTable('products')) {
            $produkAktif = Product::aktif()->get()->map(function ($p) {
                return [
                    'nama'             => $p->nama,
                    'slug'             => $p->slug,
                    'kategori'         => $p->kategori,
                    'berat'            => $p->berat,
                    'deskripsi'        => $p->deskripsi,
                    'rasa'             => $p->rasa,
                    'daya_tahan_segel' => $p->daya_tahan_segel,
                    'daya_tahan_buka'  => $p->daya_tahan_buka,
                    'saran_penyajian'  => $p->saran_penyajian,
                    'harga'            => $p->harga,
                    'harga_formatted'  => $p->harga_formatted,
                    'best_seller'      => $p->best_seller,
                    'badge'            => $p->badge,
                    'badge_class'      => $p->badge_class,
                    'aktif'            => $p->aktif,
                    'gambar'           => $p->gambar_url,
                    'shopee_url'       => $p->shopee_url,
                ];
            })->toArray();
        } else {
            $semuaProduk = config('sambal.produk', []);
            $produkAktif = array_values(array_filter($semuaProduk, fn ($p) => !empty($p['aktif'])));
        }

        // Utamakan produk Best Seller dari database untuk kartu unggulan Hero
        $produkUnggulan = collect($produkAktif)->firstWhere('best_seller', true) ?? ($produkAktif[0] ?? null);

        return view('home', [
            'produk'       => $produkUnggulan,
            'daftarProduk' => $produkAktif,
        ]);
    }
}
