<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;

class CategoryController extends Controller
{
    /** Danh sách danh mục đang hiển thị (kèm số lượng sản phẩm active). */
    public function index()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return CategoryResource::collection($categories);
    }

    /** Chi tiết danh mục theo slug + danh sách sản phẩm active trong danh mục. */
    public function show(string $slug)
    {
        $category = Category::query()
            ->where('is_active', true)
            ->where('slug', $slug)
            ->with([
                'products' => fn ($q) => $q->where('is_active', true)
                    ->with(['brand', 'category'])
                    ->orderByDesc('is_featured')
                    ->latest(),
            ])
            ->firstOrFail();

        return new CategoryResource($category);
    }
}
