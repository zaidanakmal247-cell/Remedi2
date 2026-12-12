<?php

return [
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'unique' => ':Attribute sudah digunakan.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'exists' => ':Attribute yang dipilih tidak tersedia.',
    'file' => ':Attribute harus berupa file.',
    'mimes' => ':Attribute harus berformat: :values.',
    'extensions' => ':Attribute harus berekstensi: :values.',
    'uploaded' => ':Attribute gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],
    'max' => [
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
        'file' => ':Attribute maksimal :max KB (2 MB).',
    ],

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'password',
        'posisi' => 'posisi',
        'perusahaan' => 'perusahaan',
        'lokasi_kerja' => 'lokasi kerja',
        'deskripsi' => 'deskripsi',
        'gaji' => 'gaji',
        'lowongan_id' => 'lowongan',
        'deskripsi_lamaran' => 'deskripsi lamaran',
        'cv_file' => 'CV',
    ],
];
