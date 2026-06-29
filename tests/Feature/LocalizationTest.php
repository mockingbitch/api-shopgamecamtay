<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(array $name): Product
    {
        return Product::factory()->create([
            'slug' => 'switch-oled',
            'is_active' => true,
            'name' => $name,
        ]);
    }

    public function test_product_returns_english_when_lang_en(): void
    {
        $this->makeProduct(['vi' => 'Máy Switch OLED', 'en' => 'Switch OLED Console']);

        $this->getJson('/api/products/switch-oled?lang=en')
            ->assertOk()
            ->assertJsonPath('data.name', 'Switch OLED Console');
    }

    public function test_product_returns_vietnamese_by_default(): void
    {
        $this->makeProduct(['vi' => 'Máy Switch OLED', 'en' => 'Switch OLED Console']);

        // Client không nêu ngôn ngữ (Accept-Language rỗng) → mặc định tiếng Việt.
        // (Test client của Laravel mặc định chèn 'en-us' nên ta gửi header rỗng cho sát thực tế.)
        $this->getJson('/api/products/switch-oled', ['Accept-Language' => ''])
            ->assertOk()
            ->assertJsonPath('data.name', 'Máy Switch OLED');
    }

    public function test_product_respects_accept_language_header(): void
    {
        $this->makeProduct(['vi' => 'Máy Switch OLED', 'en' => 'Switch OLED Console']);

        $this->getJson('/api/products/switch-oled', ['Accept-Language' => 'en-US,en;q=0.9'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Switch OLED Console');
    }

    public function test_falls_back_to_vietnamese_when_english_missing(): void
    {
        // Chỉ có bản tiếng Việt → yêu cầu EN phải fallback về VI.
        $this->makeProduct(['vi' => 'Chỉ Tiếng Việt']);

        $this->getJson('/api/products/switch-oled?lang=en')
            ->assertOk()
            ->assertJsonPath('data.name', 'Chỉ Tiếng Việt');
    }

    public function test_unsupported_lang_falls_back_to_default_vietnamese(): void
    {
        $this->makeProduct(['vi' => 'Máy Switch OLED', 'en' => 'Switch OLED Console']);

        // ?lang không hỗ trợ + không có Accept-Language → mặc định tiếng Việt.
        $this->getJson('/api/products/switch-oled?lang=fr', ['Accept-Language' => ''])
            ->assertOk()
            ->assertJsonPath('data.name', 'Máy Switch OLED');
    }

    public function test_category_content_is_localized(): void
    {
        Category::factory()->create([
            'slug' => 'consoles',
            'is_active' => true,
            'name' => ['vi' => 'Máy chơi game', 'en' => 'Consoles'],
        ]);

        $this->getJson('/api/categories?lang=en')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Consoles');

        $this->getJson('/api/categories?lang=vi')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Máy chơi game');
    }
}
