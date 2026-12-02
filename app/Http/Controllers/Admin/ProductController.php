<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.produk.index', compact('products'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'             => ['required', 'string', 'max:150'],
            'kategori'         => ['nullable', 'string', 'max:100'],
            'berat'            => ['required', 'string', 'max:50'],
            'harga'            => ['required', 'integer', 'min:0'],
            'deskripsi'        => ['nullable', 'string'],
            'rasa'             => ['nullable', 'string'],
            'daya_tahan_segel' => ['nullable', 'string', 'max:255'],
            'daya_tahan_buka'  => ['nullable', 'string', 'max:255'],
            'saran_penyajian'  => ['nullable', 'string'],
            'badge'            => ['nullable', 'string', 'max:50'],
            'shopee_url'       => ['nullable', 'url', 'max:500'],
            'gambar'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['slug'] = $this->generateUniqueSlug($data['nama']);
        $data['best_seller'] = $request->boolean('best_seller');
        $data['aktif'] = $request->boolean('aktif', true);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $data['nama'] . '" berhasil ditambahkan.');
    }

    public function edit(Product $produk)
    {
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, Product $produk)
    {
        $data = $request->validate([
            'nama'             => ['required', 'string', 'max:150'],
            'kategori'         => ['nullable', 'string', 'max:100'],
            'berat'            => ['required', 'string', 'max:50'],
            'harga'            => ['required', 'integer', 'min:0'],
            'deskripsi'        => ['nullable', 'string'],
            'rasa'             => ['nullable', 'string'],
            'daya_tahan_segel' => ['nullable', 'string', 'max:255'],
            'daya_tahan_buka'  => ['nullable', 'string', 'max:255'],
            'saran_penyajian'  => ['nullable', 'string'],
            'badge'            => ['nullable', 'string', 'max:50'],
            'shopee_url'       => ['nullable', 'url', 'max:500'],
            'gambar'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['best_seller'] = $request->boolean('best_seller');
        $data['aktif'] = $request->boolean('aktif');

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $produk->nama . '" berhasil diperbarui.');
    }

    public function destroy(Product $produk)
    {
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $nama = $produk->nama;
        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $nama . '" berhasil dihapus.');
    }

    private function generateUniqueSlug(string $nama): string
    {
        $slug = Str::slug($nama);
        $original = $slug;
        $counter = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $counter++;
        }

        return $slug;
    }
}
