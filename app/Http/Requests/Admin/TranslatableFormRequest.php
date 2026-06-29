<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

abstract class TranslatableFormRequest extends FormRequest
{
    /** @return list<string> */
    abstract protected function translatableFields(): array;

    /**
     * @return array<string, mixed>
     */
    protected function translatableRules(): array
    {
        $rules = [];

        foreach ($this->translatableFields() as $field) {
            $required = $field === 'name' ? 'required' : 'nullable';
            $rules["{$field}.vi"] = [$required, 'string'];
            $rules["{$field}.en"] = ['nullable', 'string'];

            if (in_array($field, ['name', 'meta_title'], true)) {
                $rules["{$field}.vi"][] = 'max:255';
                $rules["{$field}.en"][] = 'max:255';
            }

            if ($field === 'short_description') {
                $rules["{$field}.vi"][] = 'max:500';
                $rules["{$field}.en"][] = 'max:500';
            }
        }

        return $rules;
    }
}
