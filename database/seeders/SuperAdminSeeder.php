<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Membuat akun Super Admin pertama dari ADMIN_EMAIL / ADMIN_PASSWORD di .env.
 * Bila ADMIN_PASSWORD kosong, dibuat password acak yang ditampilkan sekali di terminal
 * (tidak ada password bawaan yang diketahui publik).
 * Akun yang sudah ada tidak ditimpa saat seeder dijalankan ulang.
 */
class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL') ?: 'admin@example.com';

        if (User::withTrashed()->where('email', $email)->exists()) {
            $this->command?->info("Super Admin {$email} sudah ada; data dan password tidak diubah.");
            return;
        }

        $password = env('ADMIN_PASSWORD') ?: Str::password(14, symbols: false) . '#7a';

        User::create([
            'role_id' => Role::idFor(Role::SUPER_ADMIN),
            'name' => env('ADMIN_NAME') ?: 'Super Admin',
            'email' => $email,
            'password' => Hash::make($password),
            'status' => 'active',
            'email_verified_at' => now(),
            'privacy_accepted_at' => now(),
        ]);

        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Super Admin dibuat: {$email}  /  password: {$password}");
            $this->command?->warn('Catat password ini sekarang (tidak akan ditampilkan lagi), lalu ganti setelah login pertama.');
        }
    }
}
