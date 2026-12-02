<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'nama'             => 'Sambal Kerang Kapah',
                'slug'             => 'sambal-kerang-kapah',
                'kategori'         => 'Seafood',
                'berat'            => '150 gr',
                'deskripsi'        => 'Sambal khas Balikpapan dengan daging kerang kapah segar yang gurih dan lezat. Dibuat tanpa bahan pengawet kimia, menggunakan minyak kelapa murni sebagai pengawet alami.',
                'rasa'             => 'Pedas, gurih, asin-manis, diperkaya daging kerang kapah segar',
                'daya_tahan_segel' => '1 bulan di suhu ruang, 2 bulan di kulkas',
                'daya_tahan_buka'  => 'Simpan di kulkas setelah dibuka (tanpa bahan pengawet)',
                'saran_penyajian'  => 'Sajikan dengan nasi hangat, lauk lain, atau lalapan',
                'harga'            => 0, // TODO: ganti dengan harga asli
                'best_seller'      => false,
                'badge'            => null,
                'badge_class'      => null,
                'aktif'            => true,
                'gambar'           => null,
                'stok'             => 0, // TODO: ganti dengan stok asli
            ],
            [
                'nama'             => 'Sambal Mandai',
                'slug'             => 'sambal-mandai',
                'kategori'         => 'Khas Kalimantan',
                'berat'            => '150 gr', // TODO: ganti dengan berat asli
                'deskripsi'        => 'Deskripsi Sambal Mandai akan segera diisi.', // TODO: ganti dengan deskripsi asli
                'rasa'             => null,
                'daya_tahan_segel' => null,
                'daya_tahan_buka'  => null,
                'saran_penyajian'  => null,
                'harga'            => 0, // TODO: ganti dengan harga asli
                'best_seller'      => false,
                'badge'            => 'Baru',
                'badge_class'      => 'bg-halal-emerald text-white',
                'aktif'            => true,
                'gambar'           => null,
                'stok'             => 0, // TODO: ganti dengan stok asli
            ],
            [
                'nama'             => 'Sambal Cumi Asin',
                'slug'             => 'sambal-cumi-asin',
                'kategori'         => 'Seafood',
                'berat'            => '150 gr', // TODO: ganti dengan berat asli
                'deskripsi'        => 'Deskripsi Sambal Cumi Asin akan segera diisi.', // TODO: ganti dengan deskripsi asli
                'rasa'             => null,
                'daya_tahan_segel' => null,
                'daya_tahan_buka'  => null,
                'saran_penyajian'  => null,
                'harga'            => 0, // TODO: ganti dengan harga asli
                'best_seller'      => true,
                'badge'            => 'Best Seller',
                'badge_class'      => 'bg-pastry-gold text-spiced-clove',
                'aktif'            => true,
                'gambar'           => null,
                'stok'             => 0, // TODO: ganti dengan stok asli
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
