<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas Koperasi
    |--------------------------------------------------------------------------
    */

    'nama' => env('KOPERASI_NAMA', 'Koperasi Simpan Pinjam KoperasiKu'),

    /*
    |--------------------------------------------------------------------------
    | Simpanan
    |--------------------------------------------------------------------------
    | Nominal simpanan pokok (sekali saat bergabung) dan simpanan wajib
    | (bulanan). Simpanan pokok dan wajib tidak dapat ditarik selama
    | anggota masih aktif; hanya simpanan sukarela yang dapat ditarik.
    */

    'simpanan_pokok' => (float) env('KOPERASI_SIMPANAN_POKOK', 100000),

    'simpanan_wajib' => (float) env('KOPERASI_SIMPANAN_WAJIB', 50000),

    /*
    |--------------------------------------------------------------------------
    | Pinjaman
    |--------------------------------------------------------------------------
    | Bunga flat dalam persen per bulan, tenor maksimum (bulan), plafon
    | maksimum pinjaman, dan denda keterlambatan angsuran dalam persen
    | dari nilai angsuran per hari keterlambatan.
    */

    'bunga_pinjaman' => (float) env('KOPERASI_BUNGA_PINJAMAN', 1.5),

    'tenor_min' => 1,

    'tenor_maks' => (int) env('KOPERASI_TENOR_MAKS', 36),

    'plafon_min' => 500000,

    'plafon_maks' => (float) env('KOPERASI_PLAFON_MAKS', 50000000),

    'denda_per_hari' => (float) env('KOPERASI_DENDA_PER_HARI', 0.1),

];
