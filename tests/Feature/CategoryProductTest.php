<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_has_many_products_and_product_belongs_to_category(): void
    {
        $category = Category::create(['name' => 'Electronics']);
        $first = $category->products()->create(['name' => 'Keyboard', 'price' => 25, 'quantity' => 3]);
        $second = Product::create(['name' => 'Mouse', 'price' => 15, 'quantity' => 2, 'category_id' => $category->id]);

        $this->assertTrue($first->category->is($category));
        $this->assertTrue($second->category->is($category));
        $this->assertCount(2, $category->products);
    }

    public function test_product_can_exist_without_category(): void
    {
        $product = Product::create(['name' => 'Uncategorized', 'price' => 5, 'quantity' => 1]);

        $this->assertNull($product->category);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'category_id' => null]);
    }

    public function test_deleting_category_cascades_only_to_its_products(): void
    {
        $category = Category::create(['name' => 'Electronics']);
        $product = $category->products()->create(['name' => 'Keyboard', 'price' => 25, 'quantity' => 3]);
        $unrelated = Product::create(['name' => 'Other', 'price' => 5, 'quantity' => 1]);

        $category->delete();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseHas('products', ['id' => $unrelated->id]);
    }
}
