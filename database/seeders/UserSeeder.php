<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        foreach (range(1, 10) as $number) {
            User::updateOrCreate(
                ['email' => sprintf('comprador%02d@miniproyecto3.test', $number)],
                [
                    'name' => sprintf('Comprador %02d', $number),
                    'password' => 'password',
                    'role' => 'cliente',
                ]
            );
        }

        foreach (range(1, 6) as $number) {
            User::updateOrCreate(
                ['email' => sprintf('vendedor%02d@miniproyecto3.test', $number)],
                [
                    'name' => sprintf('Vendedor %02d', $number),
                    'password' => 'password',
                    'role' => 'cliente',
                ]
            );
        }

        foreach (range(1, 2) as $number) {
            User::updateOrCreate(
                ['email' => sprintf('gerente%02d@miniproyecto3.test', $number)],
                [
                    'name' => sprintf('Gerente %02d', $number),
                    'password' => 'password',
                    'role' => 'gerente',
                ]
            );
        }
    }
}
