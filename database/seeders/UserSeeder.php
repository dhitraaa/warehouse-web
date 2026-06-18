<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'      => 'Admin Gudang',
            'email'     => 'admin@gudang.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        // Operator
        User::create([
            'name'      => 'Operator Gudang',
            'email'     => 'operator@gudang.com',
            'password'  => Hash::make('password'),
            'role'      => 'operator',
            'is_active' => true,
        ]);
    }
}