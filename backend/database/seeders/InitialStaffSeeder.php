<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class InitialStaffSeeder extends Seeder
{
    public function run(): void
    {
        $username = Str::lower(trim((string) env('INITIAL_ADMIN_USERNAME', 'admin')));
        $email = (string) env('INITIAL_ADMIN_EMAIL', 'admin@yeatra.local');
        if (User::query()->where('email', $email)->exists()) {
            return;
        }

        if (User::query()->where('username', $username)->exists()) {
            throw new RuntimeException(
                'Set INITIAL_ADMIN_USERNAME to a username that is not already in use.',
            );
        }

        $password = env('INITIAL_ADMIN_PASSWORD');
        if (! \is_string($password) || \strlen($password) < 12) {
            throw new RuntimeException(
                'Set INITIAL_ADMIN_PASSWORD to a unique password of at least 12 characters before seeding.',
            );
        }

        User::query()->create([
            'name' => (string) env('INITIAL_ADMIN_NAME', 'YeaTra Staff'),
            'username' => $username,
            'email' => $email,
            'password' => $password,
        ]);
    }
}
