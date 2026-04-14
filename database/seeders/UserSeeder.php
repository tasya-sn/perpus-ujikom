<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // ✅ ini penting
use Illuminate\Support\Facades\Hash; // ✅ ini juga

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'zara',
            'email' => 'zara@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'siswa',
        ]);
    }
}