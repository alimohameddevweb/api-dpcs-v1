<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrateur DPCS',
            'username' => 'admin',
            'email'    => 'admin@dpcs.dj',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Client Test',
            'username' => 'client01',
            'email'    => 'client@dpcs.dj',
            'password' => Hash::make('password123'),
            'role'     => 'client',
        ]);
    }
}
