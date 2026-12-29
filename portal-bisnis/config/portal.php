<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Seeded Portal Accounts
    |--------------------------------------------------------------------------
    |
    | Passwords are read exclusively from environment variables so no
    | credentials are ever hardcoded in source control.
    |
    */
    'admin_name' => env('ADMIN_NAME', 'Administrator STB'),
    'admin_email' => env('ADMIN_EMAIL', 'admin@stb-portal.ac.id'),
    'admin_password' => env('ADMIN_PASSWORD'),

    'editor_name' => env('EDITOR_NAME', 'Editor Konten STB'),
    'editor_email' => env('EDITOR_EMAIL', 'editor@stb-portal.ac.id'),
    'editor_password' => env('EDITOR_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Upload Storage Disk
    |--------------------------------------------------------------------------
    |
    | Uses Laravel's "public" disk for local development (symlinked to
    | public/storage) and can be switched to "s3" for Supabase Storage.
    |
    */
    'upload_disk' => env('PORTAL_UPLOAD_DISK', 'public'),
];
