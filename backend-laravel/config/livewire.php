<?php

return [
    // The base url used by Livewire for making POST requests and generating asset paths.
    // Set this in your .env to the public URL where the app is served, including any subfolder
    // (for example: https://www.wavefunctionvr.com/OSCEVR_backend).
    'url' => env('APP_URL', null),

    // Optional asset URL. If your app is served from a subfolder or different hostname for assets,
    // set ASSET_URL in your .env (for example: https://www.wavefunctionvr.com/OSCEVR_backend).
    'asset_url' => env('ASSET_URL', null),

    // Force Livewire temporary uploads to use local disk, avoiding direct S3/B2 uploads from the browser
    'temporary_file_upload' => [
        'disk' => env('LIVEWIRE_TEMP_DISK', 'local'),
        'directory' => env('LIVEWIRE_TEMP_DIRECTORY', 'livewire-tmp'),
        // Allow JPG/PNG/WebP by extension up to 50MB; use mimes to avoid client MIME mismatches
        'rules' => 'mimes:jpg,jpeg,png,webp|max:51200',
    ],

];
