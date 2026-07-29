<?php

return [
    'cloudinary' => [
        'cloud_name' => env('CLOUDINARY_CLOUD_NAME'),
        'api_key' => env('CLOUDINARY_API_KEY'),
        'api_secret' => env('CLOUDINARY_API_SECRET'),
        'secure' => (bool) env('CLOUDINARY_SECURE', true),
    ],

    'images' => [
        'login' => env('LOGIN_IMAGE'),
        'dashboard' => env('DASHBOARD_IMAGE'),
        'pencatatan' => env('PENCATATAN_IMAGE'),
        'barang_masuk' => env('BARANG_MASUK_IMAGE'),
        'barang_keluar' => env('BARANG_KELUAR_IMAGE'),
        'laporan' => env('LAPORAN_IMAGE'),
        'notifikasi' => env('NOTIFIKASI_IMAGE'),
    ],

    'fallbacks' => [
        'login' => 'images/placeholders/login.svg',
        'dashboard' => 'images/placeholders/dashboard.svg',
        'pencatatan' => 'images/placeholders/pencatatan.svg',
        'barang_masuk' => 'images/placeholders/pencatatan.svg',
        'barang_keluar' => 'images/placeholders/notifikasi.svg',
        'laporan' => 'images/placeholders/laporan.svg',
        'notifikasi' => 'images/placeholders/notifikasi.svg',
        'feature' => 'images/placeholders/feature.svg',
    ],
];
