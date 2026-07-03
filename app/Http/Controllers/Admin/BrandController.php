<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBrandRequest;
use App\Http\Requests\Admin\UpdateBrandRequest;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class BrandController extends Controller
{
    // Test controller
    public function index(): Response
    {
        return Inertia::render('Admin/Brands/Index', [
            'brands' => Brand::query()
                ->orderBy('name')
                ->paginate(15)
                ->through(fn (Brand $brand) => [
                    'id' => $brand->id,
                    'name' => $brand->name,
                    'slug' => $brand->slug,
                    'logo_url' => $brand->logo_url,
                    'products_count' => $brand->products()->count(),
                ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Brands/Create');
    }

    public function store(StoreBrandRequest $request): RedirectResponse
    {
        Brand::create($this->brandAttributes($request));

        return redirect()->route('admin.brands.index')
            ->with('success', 'Đã tạo thương hiệu.');
    }

    public function edit(Brand $brand): Response
    {
        return Inertia::render('Admin/Brands/Edit', [
            'brand' => [
                'id' => $brand->id,
                'name' => $brand->name,
                'slug' => $brand->slug,
                'logo_url' => $brand->logo_url,
            ],
        ]);
    }

    public function update(UpdateBrandRequest $request, Brand $brand): RedirectResponse
    {
        $brand->update($this->brandAttributes($request, $brand));

        return redirect()->route('admin.brands.index')
            ->with('success', 'Đã cập nhật thương hiệu.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        if ($brand->products()->exists()) {
            return back()->with('error', 'Không thể xoá thương hiệu đang có sản phẩm.');
        }

        if ($brand->logo && ! str_starts_with($brand->logo, 'http')) {
            Storage::disk('public')->delete($brand->logo);
        }

        $brand->delete();

        return redirect()->route('admin.brands.index')
            ->with('success', 'Đã xoá thương hiệu.');
    }

    /** @return array<string, mixed> */
    private function brandAttributes(StoreBrandRequest|UpdateBrandRequest $request, ?Brand $existing = null): array
    {
        $data = $request->safe()->except(['logo', 'remove_logo']);

        if ($request->hasFile('logo')) {
            if ($existing?->logo && ! str_starts_with($existing->logo, 'http')) {
                Storage::disk('public')->delete($existing->logo);
            }
            $data['logo'] = $request->file('logo')->store('brands', 'public');
        } elseif ($request instanceof UpdateBrandRequest && $request->boolean('remove_logo')) {
            if ($existing?->logo && ! str_starts_with($existing->logo, 'http')) {
                Storage::disk('public')->delete($existing->logo);
            }
            $data['logo'] = null;
        }

        return $data;
    }
}
