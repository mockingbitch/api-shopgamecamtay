<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = Str::title(fake()->unique()->words(3, true));
        $price = fake()->numberBetween(20, 900) * 10000; // 200k – 9.000k VND

        return [
            'category_id' => Category::factory(),
            'brand_id' => Brand::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 999999),
            'sku' => strtoupper(Str::random(8)),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(3, true),
            'price' => $price,
            'sale_price' => null,
            'stock' => fake()->numberBetween(0, 50),
            'condition' => 'new',
            'image' => 'https://picsum.photos/seed/'.Str::random(8).'/800/800',
            'images' => [],
            'specs' => [],
            'is_active' => true,
            'is_featured' => fake()->boolean(30),
        ];
    }
}
