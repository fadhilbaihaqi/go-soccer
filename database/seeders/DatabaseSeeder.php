<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Role::create([
            'name' => 'Super Admin',
            'redirect_to' => '',
        ]);
        \App\Models\Role::create([
            'name' => 'Admin',
            'redirect_to' => '',
        ]);
        \App\Models\Role::create([
            'name' => 'User',
            'redirect_to' => '',
        ]);
        \App\Models\JenisTurnamen::create([
            'nama_jenis_turnamen' => 'Liga',
        ]);
        \App\Models\JenisTurnamen::create([
            'nama_jenis_turnamen' => 'Knock Out',
        ]);

        // CREATE AKUN ADMIN
        \App\Models\User::create([
            'nama'     => 'Admin',
            'email'    => 'admin@gmail.com',
            'username' => 'admin',
            'no_hp'    => '081234567890',
            'password' => Hash::make('password'), // password
            'role_id'  => 1,
            'foto'     => 'default.png',
            'encrypt'  => 'a12s3d4f5g6h7j8k9l0',

        ]);
    }
}
