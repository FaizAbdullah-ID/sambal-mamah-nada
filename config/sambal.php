<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identitas Bisnis
    |--------------------------------------------------------------------------
    | Sumber tunggal identitas brand Sambal Mamah Nada.
    */
    'brand' => 'Sambal Mamah Nada',
    'tagline' => 'Nyaman Banar',
    'asal' => 'Balikpapan, Kalimantan Timur',
    'deskripsi_singkat' => 'Sambal kemasan dari bahan-bahan segar tanpa pengawet kimia, cocok untuk stok di rumah, oleh-oleh khas Balikpapan/Kalimantan, dan bekal perjalanan (umroh, haji, dll). Siap kirim ke seluruh Indonesia.',
    'catatan_minyak' => 'Sambal tampak berminyak karena minyak berfungsi sebagai pengawet alami.',
    'pirt' => '2026471010482-27',

    /*
    |--------------------------------------------------------------------------
    | Kontak & Pemesanan
    |--------------------------------------------------------------------------
    | WhatsApp resmi toko/admin untuk pemesanan publik dan marketplace Shopee.
    | CATATAN KEAMANAN: Jangan tampilkan nomor kerja sama/endorse di halaman publik
    | (nomor tersebut khusus untuk keperluan kerja sama internal).
    */
    'kontak' => [
        'wa_nomor'       => '085555516689',
        'wa_link'        => '6285555516689',
        'wa_tampil'      => '0855-5551-6689',
        'wa_default_msg' => 'Halo Mamah Nada, saya mau pesan Sambal.',
        'shopee_url'     => 'https://s.shopee.co.id/6Ktixgd6Dx',
    ],

    /*
    |--------------------------------------------------------------------------
    | Media Sosial Resmi
    |--------------------------------------------------------------------------
    | Tautan akun media sosial yang ditampilkan pada footer dan halaman kontak.
    */
    'sosmed' => [
        'instagram' => [
            [
                'label'  => 'Instagram Shop',
                'handle' => '@mamahnada.shop',
                'url'    => 'https://www.instagram.com/mamahnada.shop',
            ],
            [
                'label'  => 'Instagram Official',
                'handle' => '@mamahnada.official',
                'url'    => 'https://www.instagram.com/mamahnada.official',
            ],
        ],
        'tiktok' => [
            [
                'label'  => 'TikTok 01',
                'handle' => '@mamah.nada01',
                'url'    => 'https://www.tiktok.com/@mamah.nada01',
            ],
            [
                'label'  => 'TikTok Shop',
                'handle' => '@mamahnadashop',
                'url'    => 'https://www.tiktok.com/@mamahnadashop',
            ],
        ],
        'youtube' => [
            [
                'label'  => 'YouTube Official',
                'handle' => '@mamahnada.official',
                'url'    => 'https://www.youtube.com/@mamahnada.official',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Toko Offline (Hanya ada 1 lokasi)
    |--------------------------------------------------------------------------
    | Informasi gerai fisik toko untuk halaman & section Lokasi Toko.
    */
    'toko' => [
        'nama'            => 'Toko Sambal Mamah Nada',
        // TODO: ganti dengan data asli
        'alamat'          => 'Jl. Contoh Alamat Toko No. 00, Balikpapan, Kalimantan Timur',
        // TODO: ganti dengan data asli
        'alamat_singkat'  => 'Jl. Contoh Alamat Toko No. 00, Balikpapan',
        // TODO: ganti dengan data asli
        'jam_operasional' => 'Setiap hari, 09.00 - 21.00 WITA',
        // TODO: ganti dengan data asli
        'maps_url'        => 'https://maps.google.com/?q=Balikpapan',
        // Embed Google Maps (iframe siap tampil)
        // TODO: ganti dengan link embed maps asli jika sudah tersedia
        'maps_embed'      => 'https://maps.google.com/maps?q=Balikpapan&t=&z=14&ie=UTF8&iwloc=&output=embed',
    ],

    /*
    |--------------------------------------------------------------------------
    | Produk
    |--------------------------------------------------------------------------
    | Setiap produk dibuat terstruktur (nama, slug, deskripsi, berat, harga,
    | gambar, status best seller, daya tahan, saran penyajian, dan status aktif).
    | Varian ke-4 disiapkan strukturnya dengan 'aktif' => false sehingga
    | mudah diaktifkan kapan saja tanpa perlu mengubah arsitektur kode.
    */
    'produk' => [
        [
            'nama'             => 'Sambal Kerang Kapah',
            'slug'             => 'sambal-kerang-kapah',
            'berat'            => '150 gr per botol',
            'deskripsi'        => 'Pedas, gurih, asin-manis, diperkaya daging kerang kapah segar. Cocok disajikan dengan nasi hangat, lauk lain, atau lalapan.',
            'rasa'             => 'Pedas, gurih, asin-manis',
            'daya_tahan_segel' => '1 bulan di suhu ruang, 2 bulan di kulkas (belum dibuka)',
            'daya_tahan_buka'  => 'Simpan di kulkas (tanpa bahan pengawet)',
            'saran_penyajian'  => 'Dengan nasi hangat, lauk lain, atau lalapan',
            // TODO: ganti dengan data asli
            'harga'            => 0,
            'harga_formatted'  => 'Rp 00.000',
            'best_seller'      => false,
            'aktif'            => true,
            'badge'            => 'Khas Balikpapan',
            'badge_class'      => 'bg-secondary-container text-on-secondary-container',
            'kategori'         => 'kerang-kapah',
            'gambar'           => '/images/products/sambal-kerang-kapah.svg',
        ],
        [
            'nama'             => 'Sambal Mandai',
            'slug'             => 'sambal-mandai',
            // TODO: ganti dengan data asli
            'berat'            => '150 gr per botol',
            // TODO: ganti dengan data asli
            'deskripsi'        => 'Deskripsi Sambal Mandai akan segera diisi.',
            'rasa'             => 'Gurih pedas khas mandai',
            'daya_tahan_segel' => '1 bulan di suhu ruang, 2 bulan di kulkas',
            'daya_tahan_buka'  => 'Simpan di kulkas (tanpa bahan pengawet)',
            'saran_penyajian'  => 'Nikmat disantap bersama nasi hangat dan lauk pauk.',
            // TODO: ganti dengan data asli
            'harga'            => 0,
            'harga_formatted'  => 'Rp 00.000',
            'best_seller'      => false,
            'aktif'            => true,
            'badge'            => 'Khas Tiwadak',
            'badge_class'      => 'bg-pastry-gold text-spiced-clove',
            'kategori'         => 'mandai',
            'gambar'           => '/images/products/sambal-mandai.svg',
        ],
        [
            'nama'             => 'Sambal Cumi Asin',
            'slug'             => 'sambal-cumi-asin',
            // TODO: ganti dengan data asli
            'berat'            => '150 gr per botol',
            // TODO: ganti dengan data asli
            'deskripsi'        => 'Deskripsi Sambal Cumi Asin akan segera diisi.',
            'rasa'             => 'Gurih cumi asin mantap & pedas nagih',
            'daya_tahan_segel' => '1 bulan di suhu ruang, 2 bulan di kulkas',
            'daya_tahan_buka'  => 'Simpan di kulkas (tanpa bahan pengawet)',
            'saran_penyajian'  => 'Lezat disantap langsung dengan nasi putih hangat.',
            // TODO: ganti dengan data asli
            'harga'            => 0,
            'harga_formatted'  => 'Rp 00.000',
            'best_seller'      => true, // Best Seller!
            'badge'            => 'Best Seller',
            'badge_class'      => 'bg-primary text-on-primary',
            'aktif'            => true,
            'kategori'         => 'cumi-asin',
            'gambar'           => '/images/products/sambal-cumi-asin.svg',
        ],
        [
            // Varian ke-4: Disiapkan strukturnya agar mudah diaktifkan nantinya
            // TODO: ganti dengan data asli
            'nama'             => 'Varian Baru (Segera Hadir)',
            'slug'             => 'varian-baru',
            // TODO: ganti dengan data asli
            'berat'            => '150 gr per botol',
            // TODO: ganti dengan data asli
            'deskripsi'        => 'Deskripsi varian baru Sambal Mamah Nada akan segera diisi.',
            'rasa'             => 'Segera hadir',
            'daya_tahan_segel' => '1 bulan di suhu ruang, 2 bulan di kulkas',
            'daya_tahan_buka'  => 'Simpan di kulkas',
            'saran_penyajian'  => 'Dengan nasi hangat.',
            // TODO: ganti dengan data asli
            'harga'            => 0,
            'harga_formatted'  => 'Rp 00.000',
            'best_seller'      => false,
            'badge'            => 'Segera Hadir',
            'badge_class'      => 'bg-surface-container-high text-on-surface-variant',
            'aktif'            => false, // false: tidak ditampilkan di katalog publik
            'kategori'         => 'varian-baru',
            'gambar'           => '/images/products/placeholder-default.svg',
        ],
    ],
];
