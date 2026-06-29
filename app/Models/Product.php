<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    use HasFactory;
    use HasTranslations;

    /** Field nội dung dịch được (lưu JSON {"vi": ..., "en": ...}). */
    public array $translatable = [
        'name', 'short_description', 'description', 'meta_title', 'meta_description',
    ];

    protected $fillable = [
        'category_id', 'brand_id', 'name', 'slug', 'sku',
        'short_description', 'description',
        'price', 'sale_price', 'stock', 'condition',
        'image', 'images', 'specs',
        'is_active', 'is_featured', 'meta_title', 'meta_description',
    ];

    protected $casts = [
        'price' => 'integer',
        'sale_price' => 'integer',
        'stock' => 'integer',
        'images' => 'array',
        'specs' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    // ───────────────────────── Quan hệ ─────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    // ───────────────────────── Scope ─────────────────────────

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    // ───────────────────────── Accessor ─────────────────────────

    /** Giá thực tế phải trả (ưu tiên giá sale hợp lệ). */
    public function getFinalPriceAttribute(): int
    {
        if ($this->sale_price !== null && $this->sale_price > 0 && $this->sale_price < $this->price) {
            return (int) $this->sale_price;
        }

        return (int) $this->price;
    }

    public function getOnSaleAttribute(): bool
    {
        return $this->sale_price !== null && $this->sale_price > 0 && $this->sale_price < $this->price;
    }

    public function getInStockAttribute(): bool
    {
        return $this->stock > 0;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveUrl($this->image);
    }

    /** Danh sách URL ảnh gallery (đã chuẩn hoá thành URL đầy đủ). */
    public function getImageUrlsAttribute(): array
    {
        return collect($this->images ?? [])
            ->map(fn ($path) => $this->resolveUrl($path))
            ->filter()
            ->values()
            ->all();
    }

    private function resolveUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : Storage::disk('public')->url($path);
    }
}
