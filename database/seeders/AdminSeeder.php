<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_DEFAULT_PASSWORD');

        if (!$password) {
            return;
        }

        User::updateOrCreate(
            ['email' => 'admin@unsada.ac.id'],
            [
                'name' => 'Admin UNSADA',
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );
    }
}
