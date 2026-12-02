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
            'name' => 'Admin Naposo',
            'email' => 'admin@naposo.com',
            'password' => Hash::make(env('ADMIN_PASSWORD', 'NaposoEkklesia2026!')),
        ]);
    }
}
