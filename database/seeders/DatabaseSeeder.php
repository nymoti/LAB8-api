<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $category = Category::firstOrCreate(['name' => 'Informatique']);

        for ($number = 1; $number <= 15; $number++) {
            Product::firstOrCreate(
                ['name' => 'Produit '.$number, 'category_id' => $category->id],
                ['price' => $number * 10, 'quantity' => $number],
            );
        }
    }
}
