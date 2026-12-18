<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = [
            ['name' => 'Espresso Coffee Beans', 'stock' => 0, 'unit' => 'Bag (1kg)', 'min_stock' => 2],
            ['name' => 'Fresh Milk', 'stock' => 0, 'unit' => 'Box (1L)', 'min_stock' => 5],
            ['name' => 'Gallon Water', 'stock' => 0, 'unit' => 'Gallon (18L)', 'min_stock' => 4],
            ['name' => 'Matcha Powder', 'stock' => 0, 'unit' => 'Pack (500g)', 'min_stock' => 1],
            ['name' => 'Chocolate Powder', 'stock' => 0, 'unit' => 'Pack (500g)', 'min_stock' => 1],
            ['name' => 'Caramel Syrup', 'stock' => 0, 'unit' => 'Bottle (750ml)', 'min_stock' => 1],
            ['name' => 'Plastic Cup Ice 16oz', 'stock' => 0, 'unit' => 'Sleeve (50 pcs)', 'min_stock' => 2],
            ['name' => 'Croissant', 'stock' => 0, 'unit' => 'pcs', 'min_stock' => 0],
            ['name' => 'Cheesecake', 'stock' => 0, 'unit' => 'pcs', 'min_stock' => 0],
            ['name' => 'Beed Toast Bread', 'stock' => 0, 'unit' => 'pcs', 'min_stock' => 0],
            ['name' => 'Red Velvet Cake', 'stock' => 0, 'unit' => 'pcs', 'min_stock' => 0],
        ];

        foreach ($ingredients as $item) {
            Ingredient::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'stock' => $item['stock'],
                    'unit' => $item['unit'],
                    'min_stock' => $item['min_stock'],
                ]
            );
        }
    }
}