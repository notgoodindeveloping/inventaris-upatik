<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'nama_lengkap' => 'Super Admin UPA TIK',
                'email' => 'superadmin@upatik.test',
                'password' => Hash::make('password123'),
                'role' => 'superadmin',
            ]
        );

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama_lengkap' => 'Staff Admin UPA TIK',
                'email' => 'admin@upatik.test',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );
    }
}