<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

class TranslatableInput
{
    /**
     * Chuẩn hoá input form {vi, en} → mảng bản dịch cho spatie/translatable.
     * EN rỗng thì không lưu khoá en (fallback về vi khi đọc).
     *
     * @param  array<string, string|null>|null  $input
     * @return array<string, string>
     */
    public static function normalize(?array $input): array
    {
        $input ??= [];
        $vi = trim((string) ($input['vi'] ?? ''));
        $en = trim((string) ($input['en'] ?? ''));

        $translations = ['vi' => $vi];
        if ($en !== '') {
            $translations['en'] = $en;
        }

        return $translations;
    }

    /**
     * @return array{vi: string, en: string}
     */
    public static function forForm(Model $model, string $field): array
    {
        return [
            'vi' => $model->getTranslation($field, 'vi', false) ?? '',
            'en' => $model->getTranslation($field, 'en', false) ?? '',
        ];
    }
}
