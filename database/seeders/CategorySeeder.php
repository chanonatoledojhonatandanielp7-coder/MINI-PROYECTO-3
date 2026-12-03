<?php
namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bolsos',
                'description' => 'Bolsos y bolsas para diferentes ocasiones.',
            ],
            [
                'name' => 'Accesorios',
                'description' => 'Accesorios para complementar diferentes estilos.',
            ],
            [
                'name' => 'Ropa',
                'description' => 'Prendas de vestir para diferentes ocasiones.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']],
                ['description' => $category['description']]
            );
        }
    }
}
