<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin@garudahub.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Budi Klien',
            'email' => 'klien1@garudahub.com',
            'password' => Hash::make('password123'),
            'role' => 'klien',
        ]);

        User::create([
            'nama' => 'Andi Klien',
            'email' => 'klien2@garudahub.com',
            'password' => Hash::make('password123'),
            'role' => 'klien',
        ]);

        User::create([
            'nama' => 'Doni Developer',
            'email' => 'developer1@garudahub.com',
            'password' => Hash::make('password123'),
            'role' => 'developer',
        ]);

        User::create([
            'nama' => 'Rina Developer',
            'email' => 'developer2@garudahub.com',
            'password' => Hash::make('password123'),
            'role' => 'developer',
        ]);
    }
}