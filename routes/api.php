<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route công khai cho storefront (Next.js gọi tới). Prefix /api được gắn tự động.

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);

// Endpoint lấy user hiện tại qua Sanctum (dùng cho khu vực cần đăng nhập sau này).
Route::middleware('auth:sanctum')->get('/user', fn (Request $request) => $request->user());
