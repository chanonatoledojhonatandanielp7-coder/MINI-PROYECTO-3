<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::orderBy('id')->get();
        if ($categories->isEmpty()) {
            return;
        }

        $sellers = User::whereIn('email', collect(range(1, 6))
            ->map(fn (int $number) => sprintf('vendedor%02d@miniproyecto3.test', $number)))
            ->get();

        foreach ($sellers as $sellerIndex => $seller) {
            foreach (range(1, 3) as $productIndex) {
                $category = $categories[($sellerIndex + $productIndex - 1) % $categories->count()];
                $name = sprintf('Producto %02d-%02d', $sellerIndex + 1, $productIndex);

                Product::updateOrCreate(
                    ['seller_id' => $seller->id, 'name' => $name],
                    [
                        'category_id' => $category->id,
                        'description' => "Producto de demostración del {$seller->name}.",
                        'price' => 100 + (($sellerIndex + 1) * 25) + ($productIndex * 10),
                        'stock' => 10 + $productIndex,
                        'active' => true,
                    ]
                );
            }
        }
    }
}
