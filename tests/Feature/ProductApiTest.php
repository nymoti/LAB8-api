<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_with_category(): void
    {
        $category = Category::create(['name' => 'Test']);
        $body = ['name' => 'Nouveau produit', 'price' => 49.90, 'quantity' => 5, 'category_id' => $category->id];
        $response = $this->postJson('/api/products', $body)->assertCreated()->assertJsonPath('data.category_id', $category->id);
        $id = $response->json('data.id');
        $this->assertDatabaseHas('products', ['id' => $id, 'category_id' => $category->id]);
        $this->getJson('/api/products/'.$id)->assertOk()->assertJsonPath('data.name', 'Nouveau produit');
        $this->patchJson('/api/products/'.$id, ['price' => 59.90, 'category_id' => null])->assertOk()->assertJsonPath('data.price', '59.90')->assertJsonPath('data.category_id', null);
        $this->deleteJson('/api/products/'.$id)->assertNoContent();
        $this->getJson('/api/products/'.$id)->assertNotFound();
    }

    public function test_validation_rejects_invalid_input_and_category(): void
    {
        $this->postJson('/api/products', ['name' => '', 'price' => -1, 'quantity' => 5])->assertUnprocessable()->assertJsonValidationErrors(['name', 'price']);
        $body = ['name' => 'Test', 'price' => 10, 'quantity' => 1, 'category_id' => 999999];
        $this->postJson('/api/products', $body)->assertUnprocessable()->assertJsonValidationErrors('category_id');
        unset($body['category_id']);
        $id = $this->postJson('/api/products', $body)->assertCreated()->json('data.id');
        $this->patchJson('/api/products/'.$id, ['category_id' => 999999])->assertUnprocessable()->assertJsonValidationErrors('category_id');
    }

    public function test_pagination_filtering_and_sorting(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Product::create(['name' => 'Produit '.$i, 'price' => $i * 10, 'quantity' => 1]);
        }
        $this->getJson('/api/products?page=1&sort=price&direction=desc')->assertOk()->assertJsonCount(10, 'data')->assertJsonPath('data.0.price', '120.00')->assertJsonPath('meta.total', 12);
        $this->getJson('/api/products?page=2&sort=price&direction=desc')->assertOk()->assertJsonCount(2, 'data')->assertJsonPath('meta.current_page', 2)->assertJsonPath('data.0.price', '20.00');
        $this->getJson('/api/products?name=Produit&price_min=30&price_max=50&sort=price&direction=asc')->assertOk()->assertJsonCount(3, 'data')->assertJsonPath('data.0.price', '30.00')->assertJsonPath('data.2.price', '50.00');
        $this->getJson('/api/products?price_max=20')->assertOk()->assertJsonCount(2, 'data');
        $this->getJson('/api/products?price_min=30&price_max=20')->assertUnprocessable()->assertJsonValidationErrors('price_max');
    }
}
