<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CatalogApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_endpoint_is_available_under_api_prefix(): void
    {
        Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.slug', 'electronics');
    }

    public function test_authenticated_user_can_manage_the_api_cart(): void
    {
        $category = Category::create([
            'name' => 'Accessories',
            'slug' => 'accessories',
        ]);

        $product = Product::create([
            'name' => 'Demo Bag',
            'slug' => 'demo-bag',
            'description' => 'A small demo product.',
            'price' => 19.99,
            'stock' => 10,
            'category_id' => $category->id,
        ]);

        $headers = $this->authHeaders();

        $this->postJson('/api/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ], $headers)->assertOk();

        $this->getJson('/api/cart', $headers)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.items.0.product.id', $product->id)
            ->assertJsonPath('data.items.0.quantity', 2);

        $this->deleteJson("/api/cart/{$product->id}", [], $headers)
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_regular_users_cannot_access_admin_product_routes(): void
    {
        $headers = $this->authHeaders();

        $this->postJson('/api/products', [], $headers)
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden: admin only');
    }

    private function authHeaders(): array
    {
        $plainTextToken = Str::random(60);

        User::factory()->create()->forceFill([
            'api_token' => hash('sha256', $plainTextToken),
        ])->save();

        return [
            'Authorization' => 'Bearer '.$plainTextToken,
        ];
    }
}
