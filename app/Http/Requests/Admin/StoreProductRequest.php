<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class StoreProductRequest extends TranslatableFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return list<string> */
    protected function translatableFields(): array
    {
        return ['name', 'short_description', 'description', 'meta_title', 'meta_description'];
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...$this->translatableRules(),
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'price' => ['required', 'integer', 'min:0'],
            'sale_price' => ['nullable', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'condition' => ['required', Rule::in(['new', 'used'])],
            'image' => ['nullable', 'image', 'max:4096'],
            'images' => ['nullable', 'array'],
            'images.*' => ['nullable', 'string', 'max:2048'],
            'specs' => ['nullable', 'array'],
            'specs.*.key' => ['required_with:specs', 'string', 'max:100'],
            'specs.*.value' => ['nullable', 'string', 'max:500'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
        ];
    }
}
