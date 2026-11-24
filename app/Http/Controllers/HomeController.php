<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $semuaProduk = config('sambal.produk', []);

        // Filter produk aktif (varian ke-4 tidak ditampilkan ke publik)
        $produkAktif = array_values(array_filter($semuaProduk, function ($p) {
            return !empty($p['aktif']);
        }));

        // Utamakan produk Best Seller untuk kartu unggulan Hero
        $produkUnggulan = collect($produkAktif)->firstWhere('best_seller', true) ?? ($produkAktif[0] ?? null);

        return view('home', [
            'produk'       => $produkUnggulan,
            'daftarProduk' => $produkAktif,
        ]);
    }
}

