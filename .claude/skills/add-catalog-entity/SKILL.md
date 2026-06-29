---
name: add-catalog-entity
description: Thêm một thực thể catalog mới (vd Review, Coupon, Collection...) vào backend ShopGameTayCam — migration, model, Filament resource, API Resource, controller, route, test. Phần frontend (type + trang) làm ở repo storefront.
---

# Thêm một entity catalog (backend)

Ví dụ minh hoạ: thêm `Review` (đánh giá sản phẩm). Thay tên cho entity của bạn.
Mọi lệnh chạy trong container `app` (host không có PHP): `docker compose exec app <lệnh>`.

1. **Migration**: `docker compose exec app php artisan make:migration create_reviews_table`
   - Đặt cột + khoá ngoại; timestamp tự sau các migration hiện có. Giá (nếu có) lưu **số nguyên VND**.
2. **Model** (`app/Models/Review.php`): khai báo `#[Fillable([...])]` (style Laravel 13), `$casts`, quan hệ (`belongsTo` Product...), accessor nếu cần (vd `image_url`).
3. **Migrate + seed**: `docker compose exec app php artisan migrate`; thêm dữ liệu mẫu trong seeder nếu cần.
4. **Filament resource**: `docker compose exec app php artisan make:filament-resource Review --generate`, rồi sửa form/table:
   - Cột JSON → `KeyValue`; mảng → `TagsInput`; tiền tệ → `->money('VND')`; quan hệ → `Select->relationship()`.
5. **API**:
   - `app/Http/Resources/ReviewResource.php` — định nghĩa CHÍNH XÁC hình dạng JSON.
   - `app/Http/Controllers/Api/ReviewController.php` — `->active()` + eager-load quan hệ, trả Resource.
   - Đăng ký route trong `routes/api.php`.
6. **Test** (`tests/Feature`): thêm test cho endpoint mới; `docker compose exec app php artisan test` phải xanh.

## Xác minh
- `curl http://localhost:8800/api/<endpoint>` trả JSON đúng hình dạng; `docker compose exec app php artisan test` xanh; admin tạo/sửa được entity ở `/admin`.

## Hợp đồng API (xuyên repo) — BẮT BUỘC
Sau khi xong backend, **đồng bộ phía storefront (repo frontend)**: thêm `type` khớp `ReviewResource` trong `src/lib/api.ts`, hàm fetch, và trang hiển thị nếu cần. Ghi rõ hình dạng JSON (tên field, kiểu, nullable) để bên frontend làm khớp.
