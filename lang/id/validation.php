<?php

return [
    'required'             => 'Kolom :attribute wajib diisi.',
    'string'               => 'Kolom :attribute harus berupa teks.',
    'email'                => 'Format :attribute tidak valid.',
    'unique'               => ':Attribute sudah digunakan.',
    'min'                  => [
        'string' => ':Attribute minimal :min karakter.',
    ],
    'max'                  => [
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'confirmed'            => 'Konfirmasi :attribute tidak cocok.',
    'regex'                => 'Format :attribute tidak valid.',
    'exists'               => ':Attribute yang dipilih tidak valid.',
    'boolean'              => 'Kolom :attribute harus berupa true atau false.',
    'nullable'             => '',
    'required_if'          => 'Kolom :attribute wajib diisi jika :other adalah :value.',

    'attributes'           => [
        'username'         => 'username',
        'email'            => 'email',
        'password'         => 'kata sandi',
        'nama_lengkap'     => 'nama lengkap',
        'peran'            => 'peran',
        'id_departemen'    => 'departemen',
        'id_entitas'       => 'entitas',
        'kode_departemen'  => 'kode departemen',
        'nama_departemen'  => 'nama departemen',
        'nomor_telepon'    => 'nomor telepon',
        'status_aktif'     => 'status aktif',
    ],
];
