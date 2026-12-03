<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Crear o recuperar un vendedor de prueba.
        $seller = User::firstOrCreate(
            ['email' => 'vendedor.catalogo@example.test'],
            [
                'name' => 'Vendedor de prueba',
                'password' => 'password',
                'role' => 'cliente',
            ]
        );

        // Obtener las categorías.
        $categories = Category::pluck('id', 'name');

        // Productos de demostración.
        $products = [
            [
                'name' => 'Bolso Aurora',
                'category' => 'Bolsos',
                'description' => 'Bolso de demostración para el catálogo.',
                'price' => 650.00,
                'stock' => 12,
            ],
            [
                'name' => 'Accesorio Siena',
                'category' => 'Accesorios',
                'description' => 'Accesorio de demostración.',
                'price' => 280.00,
                'stock' => 20,
            ],
            [
                'name' => 'Prenda Serena',
                'category' => 'Ropa',
                'description' => 'Prenda de demostración para la tienda.',
                'price' => 450.00,
                'stock' => 8,
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                [
                    'seller_id' => $seller->id,
                    'name' => $item['name'],
                ],
                [
                    'category_id' => $categories[$item['category']],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'active' => true,
                ]
            );
        }
    }
}
