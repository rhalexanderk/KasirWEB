<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class FirstAdminSeeder extends Seeder
{
    public function run(): void
    {
        // kCreate Admin jika belum ada admin
        if (!User::where('role', 'admin')->exists()) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'admin@mail.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);
        }
    }
}