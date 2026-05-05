<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Yomono',
            'email' => 'admin@yomono.id',
            'password' => Hash::make('123456'), // Ganti sesuai keinginan
            'role' => 'admin',
        ]);
    }
}