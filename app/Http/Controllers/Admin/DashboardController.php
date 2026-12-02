<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();
        $produkAktif = Product::where('aktif', true)->count();
        $totalUser   = User::where('role', 'user')->count();

        $produkTerbaru = Product::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'produkAktif',
            'totalUser',
            'produkTerbaru'
        ));
    }
}
