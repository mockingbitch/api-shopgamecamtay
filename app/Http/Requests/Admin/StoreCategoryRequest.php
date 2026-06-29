<?php

namespace App\Http\Requests\Admin;

class StoreCategoryRequest extends TranslatableFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return list<string> */
    protected function translatableFields(): array
    {
        return ['name', 'description', 'meta_title', 'meta_description'];
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...$this->translatableRules(),
            'slug' => ['required', 'string', 'max:255', 'unique:categories,slug'],
            'image' => ['nullable', 'image', 'max:4096'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }
}
