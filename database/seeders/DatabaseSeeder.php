<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Crear un usuario de prueba si todavía no existe.
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'role' => 'cliente',
            ]
        );

        // Ejecutar los seeders del catálogo.
       $this->call([
    AdminUserSeeder::class,
    CategorySeeder::class,
    ProductSeeder::class,

        ]);
    }
}
