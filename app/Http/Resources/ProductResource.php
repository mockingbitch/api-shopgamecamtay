<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Product */
class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'price' => (int) $this->price,
            'sale_price' => $this->sale_price !== null ? (int) $this->sale_price : null,
            'final_price' => (int) $this->final_price,
            'on_sale' => (bool) $this->on_sale,
            'in_stock' => (bool) $this->in_stock,
            'stock' => (int) $this->stock,
            'condition' => $this->condition,
            'brand' => $this->whenLoaded('brand', fn () => $this->brand ? [
                'id' => $this->brand->id,
                'name' => $this->brand->name,
                'slug' => $this->brand->slug,
            ] : null),
            'category' => $this->whenLoaded('category', fn () => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ] : null),
            'image_url' => $this->image_url,
            'images' => $this->image_urls,
            // Ép về object để JSON luôn là {} thay vì [] khi rỗng (khớp Record<string,string> ở FE).
            'specs' => (object) ($this->specs ?? []),
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
        ];
    }
}
