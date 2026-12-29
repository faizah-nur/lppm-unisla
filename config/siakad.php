<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi API SIAKAD UNISLA
    |--------------------------------------------------------------------------
    |
    | Endpoint daftardosen menerima request HTTP GET dengan JSON body:
    | {"kodeprodi": "15401"} dan header x-api-key.
    |
    */
    'url' => env('SIAKAD_BASE_URL', env('SIAKAD_API_URL', 'https://api.unisla.ac.id/open/daftardosen')),
    'key' => env('SIAKAD_API_KEY'),

    'timeout' => (int) env('SIAKAD_TIMEOUT', 12),

    // Lama penyimpanan cache gabungan seluruh prodi (dalam jam)
    'cache_ttl_hours' => (int) env('SIAKAD_CACHE_TTL_HOURS', 12),

    // Lama cache sementara jika sebagian prodi gagal merespon (dalam menit)
    'partial_cache_ttl_minutes' => 30,

    'cache_key' => 'siakad_all_dosen_index_v1',

    /*
    |--------------------------------------------------------------------------
    | Daftar Kode Program Studi UNISLA (Kode PDDIKTI)
    |--------------------------------------------------------------------------
    |
    | Karena respons API hanya berisi NAMA & NIDN, pemetaan ini juga dipakai
    | untuk mengisi otomatis kolom Fakultas & Program Studi saat mendaftar.
    |
    */
    'prodi' => [
        // Fakultas Agama Islam
        '86208' => [
            'prodi' => 'S1 - Pendidikan Agama Islam',
            'fakultas' => 'Fakultas Agama Islam',
        ],
        '86232' => [
            'prodi' => 'S1 - Pendidikan Guru Madrasah Ibtidaiyah',
            'fakultas' => 'Fakultas Agama Islam',
        ],
        '86233' => [
            'prodi' => 'S1 - Pendidikan Islam Anak Usia Dini',
            'fakultas' => 'Fakultas Agama Islam',
        ],
        '60202' => [
            'prodi' => 'S1 - Ekonomi Syariah',
            'fakultas' => 'Fakultas Agama Islam',
        ],
        '86131' => [
            'prodi' => 'S2 - Magister Pendidikan Agama Islam',
            'fakultas' => 'Fakultas Agama Islam',
        ],

        // Fakultas Sains dan Teknologi
        '22201' => [
            'prodi' => 'S1 - Teknik Sipil',
            'fakultas' => 'Fakultas Sains dan Teknologi',
        ],
        '55201' => [
            'prodi' => 'S1 - Teknik Informatika',
            'fakultas' => 'Fakultas Sains dan Teknologi',
        ],
        '20201' => [
            'prodi' => 'S1 - Teknik Elektro',
            'fakultas' => 'Fakultas Sains dan Teknologi',
        ],

        // Fakultas Keguruan dan Ilmu Pendidikan
        '88203' => [
            'prodi' => 'S1 - Pendidikan Bahasa Inggris',
            'fakultas' => 'Fakultas Keguruan dan Ilmu Pendidikan',
        ],
        '84206' => [
            'prodi' => 'S1 - Pendidikan Ilmu Pengetahuan Alam',
            'fakultas' => 'Fakultas Keguruan dan Ilmu Pendidikan',
        ],
        '84202' => [
            'prodi' => 'S1 - Pendidikan Matematika',
            'fakultas' => 'Fakultas Keguruan dan Ilmu Pendidikan',
        ],

        // Fakultas Perikanan dan Peternakan
        '54245' => [
            'prodi' => 'S1 - Agrobisnis Perikanan',
            'fakultas' => 'Fakultas Perikanan dan Peternakan',
        ],
        '54242' => [
            'prodi' => 'S1 - Manajemen Sumber Daya Perairan',
            'fakultas' => 'Fakultas Perikanan dan Peternakan',
        ],
        '54231' => [
            'prodi' => 'S1 - Peternakan',
            'fakultas' => 'Fakultas Perikanan dan Peternakan',
        ],

        // Fakultas Ekonomi dan Bisnis
        '61201' => [
            'prodi' => 'S1 - Manajemen',
            'fakultas' => 'Fakultas Ekonomi dan Bisnis',
        ],
        '62201' => [
            'prodi' => 'S1 - Akuntansi',
            'fakultas' => 'Fakultas Ekonomi dan Bisnis',
        ],
        '61102' => [
            'prodi' => 'S2 - Magister Manajemen',
            'fakultas' => 'Fakultas Ekonomi dan Bisnis',
        ],

        // Fakultas Hukum
        '74201' => [
            'prodi' => 'S1 - Ilmu Hukum',
            'fakultas' => 'Fakultas Hukum',
        ],

        // Fakultas Ilmu Kesehatan
        '13251' => [
            'prodi' => 'S1 - Kesehatan Lingkungan',
            'fakultas' => 'Fakultas Ilmu Kesehatan',
        ],

        // Sekolah Vokasi
        '15401' => [
            'prodi' => 'D3 - Kebidanan',
            'fakultas' => 'Sekolah Vokasi',
        ],
    ],
];
