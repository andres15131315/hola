<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Item;

class CategoryItemSeeder extends Seeder
{
    public function run(): void
    {
        $cat1 = Category::create([
            'name' => 'Tecnología',
            'description' => 'Dispositivos y gadgets'
        ]);

        $cat2 = Category::create([
            'name' => 'Hogar',
            'description' => 'Artículos para el hogar'
        ]);

        Item::create([
            'title' => 'Laptop',
            'price' => 2500.00,
            'category_id' => $cat1->id
        ]);

        Item::create([
            'title' => 'Teléfono',
            'price' => 1200.00,
            'category_id' => $cat1->id
        ]);

        Item::create([
            'title' => 'Sofá',
            'price' => 800.00,
            'category_id' => $cat2->id
        ]);
    }
}
