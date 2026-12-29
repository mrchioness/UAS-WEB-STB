<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('portal.admin_password');
        $editorPassword = config('portal.editor_password');

        if (! is_string($adminPassword) || $adminPassword === '') {
            throw new RuntimeException('ADMIN_PASSWORD belum diisi di file .env.');
        }

        if (! is_string($editorPassword) || $editorPassword === '') {
            throw new RuntimeException('EDITOR_PASSWORD belum diisi di file .env.');
        }

        User::query()->updateOrCreate(
            ['email' => config('portal.admin_email')],
            [
                'name' => config('portal.admin_name'),
                'password' => $adminPassword,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::query()->updateOrCreate(
            ['email' => config('portal.editor_email')],
            [
                'name' => config('portal.editor_name'),
                'password' => $editorPassword,
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );
    }
}
