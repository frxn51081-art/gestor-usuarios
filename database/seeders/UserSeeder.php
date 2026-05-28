<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador
        User::create([
            'username' => 'omarqm',
            'name' => 'Administrador',
            'email' => 'omarqm@admin.com',
            'password' => Hash::make('Omar411*'),
            'role' => 'admin',
        ]);

        // 4 usuarios regulares
        for ($i = 1; $i <= 4; $i++) {
            User::create([
                'username' => "user$i",
                'name' => "Usuario Regular $i",
                'email' => "user$i@example.com",
                'password' => Hash::make('password'),
                'role' => 'user',
            ]);
        }
    }
}