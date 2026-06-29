<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTranslatableTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_create_product_saves_both_locales(): void
    {
        $category = Category::factory()->create();

        $this->post('/admin/products', [
            'name' => ['vi' => 'Tên Tiếng Việt', 'en' => 'English Name'],
            'short_description' => ['vi' => 'Mô tả ngắn', 'en' => ''],
            'slug' => 'san-pham-da-ngon-ngu',
            'category_id' => $category->id,
            'price' => 100000,
            'stock' => 3,
            'condition' => 'new',
            'is_active' => true,
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'san-pham-da-ngon-ngu')->firstOrFail();
        $this->assertSame('Tên Tiếng Việt', $product->getTranslation('name', 'vi'));
        $this->assertSame('English Name', $product->getTranslation('name', 'en'));
    }

    public function test_create_product_without_english_falls_back(): void
    {
        $category = Category::factory()->create();

        $this->post('/admin/products', [
            'name' => ['vi' => 'Chỉ Tiếng Việt', 'en' => ''],
            'slug' => 'chi-tieng-viet',
            'category_id' => $category->id,
            'price' => 50000,
            'stock' => 1,
            'condition' => 'new',
            'is_active' => true,
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'chi-tieng-viet')->firstOrFail();
        $this->assertArrayNotHasKey('en', $product->getTranslations('name'));
        $this->assertSame('Chỉ Tiếng Việt', $product->getTranslation('name', 'en'));
    }

    public function test_edit_form_loads_and_saves_translations(): void
    {
        $product = Product::factory()->create(['slug' => 'sua-toi']);
        $product->setTranslations('name', ['vi' => 'VI cũ', 'en' => 'EN old']);
        $product->save();

        $this->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Admin/Products/Edit')
                ->where('product.name.vi', 'VI cũ')
                ->where('product.name.en', 'EN old')
            );

        $this->put("/admin/products/{$product->id}", [
            'name' => ['vi' => 'VI mới', 'en' => 'EN new'],
            'slug' => 'sua-toi',
            'price' => $product->price,
            'stock' => $product->stock,
            'condition' => $product->condition,
            'is_active' => true,
        ])->assertRedirect(route('admin.products.index'));

        $fresh = $product->fresh();
        $this->assertSame('VI mới', $fresh->getTranslation('name', 'vi'));
        $this->assertSame('EN new', $fresh->getTranslation('name', 'en'));
    }
}
