<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chọn ngôn ngữ cho request API:
 *   1. Tham số ?lang= (hoặc ?locale=) nếu hợp lệ.
 *   2. Header Accept-Language.
 *   3. Mặc định 'vi'.
 * spatie/laravel-translatable dùng app locale này để resolve nội dung khi trả về.
 */
class SetLocale
{
    /** Các ngôn ngữ được hỗ trợ (khớp fallback 'vi' trong config/translatable.php). */
    public const SUPPORTED = ['vi', 'en'];

    public const DEFAULT = 'vi';

    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($this->resolveLocale($request));

        return $next($request);
    }

    private function resolveLocale(Request $request): string
    {
        $explicit = $request->query('lang') ?? $request->query('locale');
        if (is_string($explicit) && in_array($explicit, self::SUPPORTED, true)) {
            return $explicit;
        }

        // getPreferredLanguage trả về locale hỗ trợ khớp Accept-Language nhất;
        // nếu header rỗng/không khớp sẽ trả phần tử đầu danh sách (vi).
        $preferred = $request->getPreferredLanguage(self::SUPPORTED);

        return in_array($preferred, self::SUPPORTED, true) ? $preferred : self::DEFAULT;
    }
}
