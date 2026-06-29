<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\TranslatableInput;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Products/Index', [
            'products' => Product::query()
                ->with(['category:id,name', 'brand:id,name'])
                ->latest()
                ->paginate(15)
                ->through(fn (Product $product) => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'sku' => $product->sku,
                    'price' => $product->price,
                    'final_price' => $product->final_price,
                    'stock' => $product->stock,
                    'condition' => $product->condition,
                    'is_active' => $product->is_active,
                    'is_featured' => $product->is_featured,
                    'image_url' => $product->image_url,
                    'category' => $product->category?->name,
                    'brand' => $product->brand?->name,
                ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Products/Create', $this->formOptions());
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        Product::create($this->productAttributes($request));

        return redirect()->route('admin.products.index')
            ->with('success', 'Đã tạo sản phẩm.');
    }

    public function edit(Product $product): Response
    {
        return Inertia::render('Admin/Products/Edit', [
            ...$this->formOptions(),
            'product' => $this->productPayload($product),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($this->productAttributes($request, $product));

        return redirect()->route('admin.products.index')
            ->with('success', 'Đã cập nhật sản phẩm.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image && ! str_starts_with($product->image, 'http')) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Đã xoá sản phẩm.');
    }

    /** @return array<string, mixed> */
    private function formOptions(): array
    {
        return [
            'categories' => Category::query()->orderBy('sort_order')->get(['id', 'name']),
            'brands' => Brand::query()->orderBy('name')->get(['id', 'name']),
        ];
    }

    /** @return array<string, mixed> */
    private function productPayload(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => TranslatableInput::forForm($product, 'name'),
            'short_description' => TranslatableInput::forForm($product, 'short_description'),
            'description' => TranslatableInput::forForm($product, 'description'),
            'meta_title' => TranslatableInput::forForm($product, 'meta_title'),
            'meta_description' => TranslatableInput::forForm($product, 'meta_description'),
            'slug' => $product->slug,
            'sku' => $product->sku,
            'category_id' => $product->category_id,
            'brand_id' => $product->brand_id,
            'price' => $product->price,
            'sale_price' => $product->sale_price,
            'stock' => $product->stock,
            'condition' => $product->condition,
            'image_url' => $product->image_url,
            'images' => $product->images ?? [],
            'specs' => collect($product->specs ?? [])->map(fn ($value, $key) => ['key' => $key, 'value' => $value])->values()->all(),
            'is_active' => $product->is_active,
            'is_featured' => $product->is_featured,
        ];
    }

    /** @return array<string, mixed> */
    private function productAttributes(StoreProductRequest|UpdateProductRequest $request, ?Product $existing = null): array
    {
        $data = $request->safe()->except([
            'name', 'short_description', 'description', 'meta_title', 'meta_description',
            'image', 'remove_image', 'images', 'specs',
        ]);

        foreach (['name', 'short_description', 'description', 'meta_title', 'meta_description'] as $field) {
            $data[$field] = TranslatableInput::normalize($request->input($field));
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['images'] = array_values(array_filter($request->input('images', [])));
        $data['specs'] = $this->normalizeSpecs($request->input('specs', []));

        if ($request->hasFile('image')) {
            if ($existing?->image && ! str_starts_with($existing->image, 'http')) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        } elseif ($request instanceof UpdateProductRequest && $request->boolean('remove_image')) {
            if ($existing?->image && ! str_starts_with($existing->image, 'http')) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = null;
        }

        return $data;
    }

    /** @param  list<array{key?: string, value?: string|null}>|null  $rows */
    private function normalizeSpecs(?array $rows): array
    {
        $specs = [];
        foreach ($rows ?? [] as $row) {
            $key = trim((string) ($row['key'] ?? ''));
            if ($key === '') {
                continue;
            }
            $specs[$key] = (string) ($row['value'] ?? '');
        }

        return $specs;
    }
}
