<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'ZAKI ZAKARIA', 'email' => 'zaki@example.com'],
            ['name' => 'ISRA NASWA', 'email' => 'isra@example.com'],
            ['name' => 'AGISTHA ARDA', 'email' => 'agistha@example.com'],
            ['name' => 'JOVANDA KELVIN', 'email' => 'jovanda@example.com'],
            ['name' => 'JUSAFA IDO', 'email' => 'jusafa@example.com'],
        ];

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => Hash::make('12345678'),
            ]);
        }
    }
}
