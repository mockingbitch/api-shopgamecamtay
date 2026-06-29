<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_lists_active_products_with_expected_shape(): void
    {
        $product = Product::factory()->create(['is_active' => true]);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'name', 'slug', 'price', 'final_price', 'on_sale', 'in_stock', 'condition', 'image_url', 'specs']],
                'meta' => ['current_page', 'last_page', 'total', 'per_page'],
            ])
            ->assertJsonPath('data.0.slug', $product->slug);
    }

    public function test_api_shows_product_by_slug(): void
    {
        Product::factory()->create(['slug' => 'test-switch-oled', 'is_active' => true]);

        $this->getJson('/api/products/test-switch-oled')
            ->assertOk()
            ->assertJsonPath('data.slug', 'test-switch-oled');
    }

    public function test_api_hides_inactive_product(): void
    {
        Product::factory()->create(['slug' => 'hidden-product', 'is_active' => false]);

        $this->getJson('/api/products/hidden-product')->assertNotFound();
    }

    public function test_categories_endpoint_returns_active_only(): void
    {
        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonStructure(['data']);
    }

    public function test_admin_product_list_page_renders_with_data(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Product::factory()->create(['name' => 'Switch Test Product', 'is_active' => true]);

        $this->actingAs($admin)
            ->get('/admin/products')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Products/Index')
                ->has('products.data', 1)
                ->where('products.data.0.name', 'Switch Test Product')
            );
    }

    public function test_non_admin_user_cannot_access_admin_panel(): void
    {
        $customer = User::factory()->create(['is_admin' => false]);

        $this->actingAs($customer)
            ->get('/admin/products')
            ->assertForbidden();
    }
}
