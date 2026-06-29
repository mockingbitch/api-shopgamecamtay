<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Danh sách sản phẩm (công khai). Hỗ trợ lọc: category (slug), featured, search, condition.
     * Trả về JSON phân trang chuẩn Laravel ({ data, links, meta }).
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->integer('per_page', 12);
        $perPage = max(1, min($perPage, 100)); // chặn lạm dụng; catalog lớn nên có sitemap riêng

        $products = Product::query()
            ->active()
            ->with(['brand', 'category'])
            ->when($request->filled('category'), function ($q) use ($request) {
                $slug = $request->string('category');
                $q->whereHas('category', fn ($c) => $c->where('slug', $slug));
            })
            ->when($request->boolean('featured'), fn ($q) => $q->featured())
            ->when($request->filled('condition'), fn ($q) => $q->where('condition', $request->string('condition')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(fn ($s) => $s->where('name', 'like', $term)->orWhere('short_description', 'like', $term));
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    /** Chi tiết sản phẩm theo slug (chỉ sản phẩm đang active). */
    public function show(string $slug)
    {
        $product = Product::query()
            ->active()
            ->with(['brand', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        return new ProductResource($product);
    }
}
