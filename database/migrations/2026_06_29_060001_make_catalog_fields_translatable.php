<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Các field nội dung dịch được (spatie/laravel-translatable) → cột JSON {"vi": ..., "en": ...}.
     * slug / brand / specs / giá giữ nguyên (không dịch ở v1).
     */
    private array $map = [
        'products' => ['name', 'short_description', 'description', 'meta_title', 'meta_description'],
        'categories' => ['name', 'description', 'meta_title', 'meta_description'],
    ];

    public function up(): void
    {
        foreach ($this->map as $table => $columns) {
            foreach ($columns as $col) {
                $tmp = $col.'_i18n';

                // 1) Cột JSON tạm.
                Schema::table($table, fn (Blueprint $t) => $t->json($tmp)->nullable());

                // 2) Gói giá trị hiện tại vào khoá "vi" (giữ NULL nếu rỗng).
                DB::table($table)->update([
                    $tmp => DB::raw("IF(`$col` IS NULL, NULL, JSON_OBJECT('vi', `$col`))"),
                ]);

                // 3) Bỏ cột cũ, đổi tên cột tạm về tên gốc.
                Schema::table($table, fn (Blueprint $t) => $t->dropColumn($col));
                Schema::table($table, fn (Blueprint $t) => $t->renameColumn($tmp, $col));
            }
        }
    }

    public function down(): void
    {
        foreach ($this->map as $table => $columns) {
            foreach ($columns as $col) {
                $tmp = $col.'_plain';

                // description là longText, còn lại string — dùng text cho an toàn rồi giữ kiểu cũ là đủ cho rollback.
                Schema::table($table, fn (Blueprint $t) => $t->longText($tmp)->nullable());

                DB::table($table)->update([
                    $tmp => DB::raw("JSON_UNQUOTE(JSON_EXTRACT(`$col`, '$.vi'))"),
                ]);

                Schema::table($table, fn (Blueprint $t) => $t->dropColumn($col));
                Schema::table($table, fn (Blueprint $t) => $t->renameColumn($tmp, $col));
            }
        }
    }
};
