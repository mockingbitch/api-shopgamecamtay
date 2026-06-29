---
name: run-dev
description: Khởi động backend ShopGameTayCam (Laravel API + Admin qua Docker nginx + php-fpm + mysql) để phát triển hoặc kiểm thử. Dùng khi cần chạy API/admin hoặc xác minh thay đổi backend.
---

# Chạy backend ShopGameTayCam (dev)

## Khởi động — Docker (nginx + php-fpm + mysql)
```bash
docker compose up -d --build                              # build + bật web (8800), php-fpm, mysql
docker compose exec app php artisan migrate --seed         # tạo bảng + dữ liệu mẫu (lần đầu / khi cần)
docker compose exec app php artisan storage:link           # cho ảnh upload (lần đầu, nếu chưa có)
```
- API: http://localhost:8800/api/products
- Admin: http://localhost:8800/admin — đăng nhập **admin@shopgametaycam.test / password** (đổi ngay).
- Tắt: `docker compose down`. Xem log: `docker compose logs -f`.

> Mọi lệnh PHP/artisan/composer/test chạy trong container `app`: `docker compose exec app <lệnh>`
> (host không có PHP). Gợi ý: `alias dc='docker compose'`.
> Web (nginx) ở cổng **8800** (`APP_PORT` trong `.env`). DB credential nội suy từ `.env`
> (cần `DB_CONNECTION=mysql`, `DB_HOST=mysql`).

## Xác minh nhanh
```bash
curl http://localhost:8800/api/products | head -c 300       # API trả JSON
```

## Sự cố thường gặp
- **Cổng bị chiếm**: đổi `APP_PORT` trong `.env`, rồi `docker compose down && docker compose up -d`. Nếu đổi cổng, báo repo storefront cập nhật `API_URL`.
- **API trống/không có sản phẩm**: kiểm tra đã `docker compose exec app php artisan migrate --seed`.
- **mysql chưa sẵn sàng**: `docker ps` — container `shopgametaycam-mysql-1` phải `healthy` (app `depends_on` mysql healthy).
- **Đổi UID/GID host (`WWWUSER`/`WWWGROUP` trong `.env`)** → phải build lại: `docker compose up -d --build`.

> Storefront (Next.js) là **repo riêng**; chạy theo hướng dẫn của repo đó và trỏ `API_URL` về http://localhost:8800/api.
