<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin: username "admin", password "admin123" (disimpan ter-hash)
        User::updateOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('admin123')]
        );
    }
}
