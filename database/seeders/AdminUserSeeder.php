<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! is_string($email) || trim($email) === '' || ! is_string($password) || $password === '') {
            $this->command?->warn('ADMIN_EMAIL dan ADMIN_PASSWORD belum diisi di .env; akun admin tidak dibuat.');

            return;
        }

        User::updateOrCreate(
            ['email' => trim($email)],
            [
                'name' => 'Administrator',
                'password' => $password,
                'role' => 'admin',
            ],
        );
    }
}
