<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@geli.com',
            'password' => Hash::make('admin'),
        ]);

        User::factory()->create([
            'name' => 'Tester',
            'email' => 'test@geli.com',
            'password' => Hash::make('test'),
        ]);
    }
}