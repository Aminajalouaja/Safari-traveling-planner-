<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::create([
            'name'     => 'Administrateur',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('admin1234'),
            'role'     => 'admin',
        ]);

        // Test user account
        User::create([
            'name'     => 'amina Test',
            'email'    => 'user@gmail.com',
            'password' => Hash::make('user1234'),
            'role'     => 'user',
        ]);
    }
}