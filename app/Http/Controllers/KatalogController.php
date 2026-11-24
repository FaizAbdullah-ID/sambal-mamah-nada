<?php

namespace App\Http\Controllers;

class KatalogController extends Controller
{
    public function index()
    {
        // Sumber data produk diambil terpusat dari config/sambal.php
        $semuaProduk = config('sambal.produk', []);

        // Hanya tampilkan produk yang aktif (varian ke-4 siap di struktur tapi belum aktif)
        $produk = array_values(array_filter($semuaProduk, function ($p) {
            return !empty($p['aktif']);
        }));

        return view('katalog', compact('produk'));
    }
}

