<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed database aplikasi.
     */
    public function run(): void
    {
        // Akun demo khusus development lokal (lihat README).
        // Password otomatis di-hash oleh cast 'hashed' pada model User.
        User::updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo User',
                'password' => 'password123',
                'email_verified_at' => now(),
            ],
        );

        $this->call(ServicePackageSeeder::class);
    }
}
