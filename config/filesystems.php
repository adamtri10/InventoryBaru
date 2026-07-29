<?php

$cloudinaryUrl = env('CLOUDINARY_URL');
$cloudinaryCloudName = env('CLOUDINARY_CLOUD_NAME');
$cloudinaryApiKey = env('CLOUDINARY_API_KEY', env('CLOUDINARY_KEY'));
$cloudinaryApiSecret = env('CLOUDINARY_API_SECRET', env('CLOUDINARY_SECRET'));

if (! $cloudinaryUrl && $cloudinaryCloudName && $cloudinaryApiKey && $cloudinaryApiSecret) {
    $cloudinaryUrl = sprintf(
        'cloudinary://%s:%s@%s',
        $cloudinaryApiKey,
        $cloudinaryApiSecret,
        $cloudinaryCloudName,
    );
}

return [
    'default' => env('FILESYSTEM_DISK', 'local'),

    'disks' => [
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

        'cloudinary' => [
            'driver' => 'cloudinary',
            'url' => $cloudinaryUrl ?: null,
            'cloud' => $cloudinaryCloudName,
            'key' => $cloudinaryApiKey,
            'secret' => $cloudinaryApiSecret,
            'secure' => (bool) env('CLOUDINARY_SECURE', true),
            'throw' => false,
        ],
    ],
];
