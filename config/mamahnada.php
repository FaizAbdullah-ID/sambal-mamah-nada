<?php

// Mengambil sumber tunggal data bisnis dari config/sambal.php
$sambal = require __DIR__ . '/sambal.php';

return array_merge($sambal, [
    'nama'           => $sambal['brand'],
    'tagline'        => $sambal['tagline'],
    'asal'           => $sambal['asal'],
    'deskripsi'      => $sambal['deskripsi_singkat'],
    'whatsapp'       => $sambal['kontak']['wa_link'],
    'wa_nomor'       => $sambal['kontak']['wa_nomor'],
    'wa_tampil'      => $sambal['kontak']['wa_tampil'],
    'wa_default_msg' => $sambal['kontak']['wa_default_msg'],
    'shopee'         => $sambal['kontak']['shopee_url'],
    'shopee_url'     => $sambal['kontak']['shopee_url'],
    'pirt'           => $sambal['pirt'],
    'alamat'         => $sambal['toko']['alamat'],
    'alamat_singkat' => $sambal['toko']['alamat_singkat'],
    'jam_buka'       => $sambal['toko']['jam_operasional'],
    'jam_buka_hari'  => $sambal['toko']['jam_operasional'],
    'maps_url'       => $sambal['toko']['maps_url'],
    'maps_embed'     => $sambal['toko']['maps_embed'],
]);
