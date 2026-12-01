<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@miniproyecto3.test',
            ],
            [
                'name' => 'admin',
                'password' => 'nimda',
                'role' => 'administrador',
            ]
        );
    }
}