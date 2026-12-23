<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('services.admin.default_password');

        if (blank($password)) {
            throw new RuntimeException(
                'ADMIN_DEFAULT_PASSWORD belum diatur pada file .env.'
            );
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@unsada.ac.id'],
            [
                'name' => 'Admin UNSADA',
                'password' => $password,
                'role' => 'admin',
                'is_active' => true,
                'must_change_password' => false,
            ]
        );

        if ($admin->wasRecentlyCreated) {
            $this->command?->info(
                'Akun Admin Utama berhasil dibuat.'
            );
        } else {
            $this->command?->info(
                'Akun Admin Utama sudah tersedia. Data akun tidak diubah.'
            );
        }
    }
}
