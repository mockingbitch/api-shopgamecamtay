<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends TranslatableFormRequest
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
        $categoryId = $this->route('category')?->id;

        return [
            ...$this->translatableRules(),
            'slug' => ['required', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($categoryId)],
            'image' => ['nullable', 'image', 'max:4096'],
            'remove_image' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }
}
