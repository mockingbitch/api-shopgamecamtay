<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateProductRequest extends TranslatableFormRequest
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
        $productId = $this->route('product')?->id;

        return [
            ...$this->translatableRules(),
            'slug' => ['required', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($productId)],
            'sku' => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($productId)],
            'category_id' => ['nullable', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'price' => ['required', 'integer', 'min:0'],
            'sale_price' => ['nullable', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'condition' => ['required', Rule::in(['new', 'used'])],
            'image' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['boolean'],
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
