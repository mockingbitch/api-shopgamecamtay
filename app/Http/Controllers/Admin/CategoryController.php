<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Support\TranslatableInput;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Categories/Index', [
            'categories' => Category::query()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(15)
                ->through(fn (Category $category) => [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'is_active' => $category->is_active,
                    'sort_order' => $category->sort_order,
                    'products_count' => $category->products()->count(),
                    'image_url' => $category->image_url,
                ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Categories/Create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::create($this->categoryAttributes($request));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Đã tạo danh mục.');
    }

    public function edit(Category $category): Response
    {
        return Inertia::render('Admin/Categories/Edit', [
            'category' => $this->categoryPayload($category),
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($this->categoryAttributes($request, $category));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Đã cập nhật danh mục.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Không thể xoá danh mục đang có sản phẩm.');
        }

        if ($category->image && ! str_starts_with($category->image, 'http')) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Đã xoá danh mục.');
    }

    /** @return array<string, mixed> */
    private function categoryPayload(Category $category): array
    {
        return [
            'id' => $category->id,
            'name' => TranslatableInput::forForm($category, 'name'),
            'description' => TranslatableInput::forForm($category, 'description'),
            'meta_title' => TranslatableInput::forForm($category, 'meta_title'),
            'meta_description' => TranslatableInput::forForm($category, 'meta_description'),
            'slug' => $category->slug,
            'image_url' => $category->image_url,
            'is_active' => $category->is_active,
            'sort_order' => $category->sort_order,
        ];
    }

    /** @return array<string, mixed> */
    private function categoryAttributes(StoreCategoryRequest|UpdateCategoryRequest $request, ?Category $existing = null): array
    {
        $data = $request->safe()->except([
            'name', 'description', 'meta_title', 'meta_description', 'image', 'remove_image',
        ]);

        foreach (['name', 'description', 'meta_title', 'meta_description'] as $field) {
            $data[$field] = TranslatableInput::normalize($request->input($field));
        }

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($existing?->image && ! str_starts_with($existing->image, 'http')) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        } elseif ($request instanceof UpdateCategoryRequest && $request->boolean('remove_image')) {
            if ($existing?->image && ! str_starts_with($existing->image, 'http')) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = null;
        }

        return $data;
    }
}
