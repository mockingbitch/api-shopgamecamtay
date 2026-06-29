<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chỉ cho user là quản trị (is_admin = true) vào khu vực /admin.
 * User đăng nhập nhưng không phải admin → 403. Chưa đăng nhập đã bị chặn bởi middleware `auth`.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->is_admin) {
            abort(403, 'Chỉ quản trị viên mới truy cập được khu vực này.');
        }

        return $next($request);
    }
}
