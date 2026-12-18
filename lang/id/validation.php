<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pesan Validasi Bahasa Indonesia
    |--------------------------------------------------------------------------
    | Mencakup aturan yang digunakan aplikasi. Aturan lain yang tidak
    | tercantum memakai bahasa fallback (en).
    */

    'accepted' => ':Attribute harus disetujui.',
    'after' => ':Attribute harus setelah tanggal :date.',
    'after_or_equal' => ':Attribute harus sama dengan atau setelah :date.',
    'array' => ':Attribute harus berupa daftar.',
    'before' => ':Attribute harus sebelum tanggal :date.',
    'before_or_equal' => ':Attribute harus sama dengan atau sebelum :date.',
    'between' => [
        'numeric' => ':Attribute harus antara :min dan :max.',
        'string' => ':Attribute harus antara :min dan :max karakter.',
    ],
    'boolean' => ':Attribute harus bernilai ya atau tidak.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi saat ini salah.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'decimal' => ':Attribute maksimal memiliki :decimal angka desimal.',
    'different' => ':Attribute harus berbeda dengan :other.',
    'digits' => ':Attribute harus :digits digit angka.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak valid.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'integer' => ':Attribute harus berupa bilangan bulat.',
    'lowercase' => ':Attribute harus menggunakan huruf kecil.',
    'max' => [
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'numeric' => ':Attribute harus berupa angka.',
    'password' => [
        'letters' => ':Attribute harus mengandung minimal satu huruf.',
        'mixed' => ':Attribute harus mengandung huruf besar dan huruf kecil.',
        'numbers' => ':Attribute harus mengandung minimal satu angka.',
        'symbols' => ':Attribute harus mengandung minimal satu simbol.',
        'uncompromised' => ':Attribute ini pernah bocor. Gunakan kata sandi lain.',
    ],
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':Attribute wajib diisi.',
    'required_if' => ':Attribute wajib diisi bila :other adalah :value.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah terdaftar.',

    'custom' => [],

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'current_password' => 'kata sandi saat ini',
        'nik' => 'NIK',
        'nama' => 'nama',
        'jenis_kelamin' => 'jenis kelamin',
        'tempat_lahir' => 'tempat lahir',
        'tanggal_lahir' => 'tanggal lahir',
        'alamat' => 'alamat',
        'no_hp' => 'nomor HP',
        'pekerjaan' => 'pekerjaan',
        'jenis' => 'jenis simpanan',
        'tipe' => 'jenis transaksi',
        'jumlah' => 'jumlah',
        'tanggal' => 'tanggal',
        'keterangan' => 'keterangan',
        'keputusan' => 'keputusan',
        'catatan' => 'catatan',
        'tanggal_pencairan' => 'tanggal pencairan',
        'tanggal_bayar' => 'tanggal bayar',
        'dari' => 'tanggal awal',
        'sampai' => 'tanggal akhir',
        'persetujuan' => 'persetujuan',
    ],

];
