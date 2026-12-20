<?php

/*
|--------------------------------------------------------------------------
| Pengaturan Pembayaran Barokah Mart
|--------------------------------------------------------------------------
| SEMUA DATA DI BAWAH INI ADALAH CONTOH. Silakan ganti dengan data asli toko.
|
| - Gambar QRIS : simpan gambar QRIS asli di folder public/images/
|                 (misal public/images/qris.png) lalu ubah 'gambar' di bawah
|                 menjadi 'images/qris.png' (atau isi PAYMENT_QRIS_IMAGE di .env).
| - Nomor bank  : tambah / hapus / ubah baris pada daftar 'banks'.
*/

return [

    'toko' => [
        'nama'   => 'Barokah Mart',
        'alamat' => 'Jl. Raya Barokah No. 123, Desa Makmur, Kec. Sejahtera, Kab. Sentosa',
        'telp'   => '0800-1123-8899',
    ],

    // Biaya antar (ongkir) bila pelanggan memilih "Diantar karyawan".
    // Ubah angkanya di sini atau isi ONGKIR_ANTAR di .env. Ambil di toko = Rp0.
    'ongkir_antar' => (int) env('ONGKIR_ANTAR', 5000),

    'qris' => [
        'gambar'    => env('PAYMENT_QRIS_IMAGE', 'images/qris.jpeg'),
        'atas_nama' => 'BAROKAH MART',
    ],

    'banks' => [
        ['bank' => 'BCA',     'no_rekening' => '1234567890',    'atas_nama' => 'Barokah Mart'],
        ['bank' => 'Mandiri', 'no_rekening' => '1230009876543', 'atas_nama' => 'Barokah Mart'],
        ['bank' => 'BRI',     'no_rekening' => '012301000123456', 'atas_nama' => 'Barokah Mart'],
    ],

];
