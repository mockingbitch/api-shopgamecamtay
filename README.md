# ShopGameTayCam — Backend (Laravel API + Admin)

Service backend cho web bán **game & tay cầm** (Nintendo, Switch, phụ kiện), **ưu tiên SEO**.
Repo này cung cấp **API JSON** (`/api`) cho storefront Next.js (repo riêng) và **dashboard admin** (Filament) tại `/admin`.

- **Stack:** Laravel 13 · PHP 8.4 · Filament v5 · Sanctum · MySQL 8.4
- **Hạ tầng:** Docker — nginx + php-fpm + mysql (`compose.yaml` + `.docker/`). Host **không cần** PHP/Composer.

## Yêu cầu
- Docker + Docker Compose v2 (`docker compose ...`).

## Quickstart

```bash
# 1. Tạo .env (đã cấu hình sẵn cho MySQL trong container)
cp .env.example .env

# (tuỳ chọn) khớp UID/GID host để file qua bind mount đúng chủ:
#   sửa WWWUSER / WWWGROUP trong .env = kết quả `id -u` / `id -g`

# 2. Bật stack (build lần đầu): nginx (8800) + php-fpm + mysql
docker compose up -d --build

# 3. Khởi tạo app
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed     # 4 danh mục, 4 hãng, 15 sản phẩm
docker compose exec app php artisan storage:link       # cho ảnh upload qua admin
```

Xong:
- **API:** http://localhost:8800/api/products
- **Admin:** http://localhost:8800/admin — đăng nhập **admin@shopgametaycam.test** / **password** → **đổi mật khẩu ngay**.

## Lệnh thường dùng

Mọi lệnh PHP/artisan/composer chạy **trong container `app`** (host không có PHP). Gợi ý: `alias dc='docker compose'`.

```bash
docker compose exec app php artisan test     # chạy test (phải xanh trước khi commit)
docker compose exec app php artisan <cmd>     # artisan bất kỳ
docker compose exec app composer <cmd>        # composer
docker compose logs -f                         # xem log
docker compose down                            # tắt (giữ dữ liệu trong volume)
```

## API (công khai, chỉ đọc) — prefix `/api`
- `GET /api/products` — lọc: `category`, `featured`, `condition`, `search`, `per_page`
- `GET /api/products/{slug}`
- `GET /api/categories`, `GET /api/categories/{slug}`
- **Đa ngôn ngữ:** thêm `?lang=vi|en` (hoặc header `Accept-Language`); mặc định `vi`. Nội dung
  (tên, mô tả, field SEO) trả theo locale; kiểu field giữ nguyên `string`.

> **Hợp đồng API xuyên repo:** hình dạng JSON ở `app/Http/Resources/*` phải khớp type bên storefront (`src/lib/api.ts`). Đổi field → ghi rõ thay đổi cho repo frontend.

## Cấu hình & ghi chú
- DB credential nội suy từ `.env` (`DB_CONNECTION=mysql`, `DB_HOST=mysql`) → MySQL container và Laravel luôn dùng chung. Đổi cổng web: sửa `APP_PORT`; cổng MySQL ra host (chỉ loopback): `FORWARD_DB_PORT`.
- DB `testing` cho `artisan test` được tạo tự động khi mysql khởi tạo (`.docker/mysql/create-testing-database.sh`).
- **Không commit `.env`** hay bất kỳ secret nào. CORS: chỉnh `FRONTEND_URL` theo domain storefront khi deploy.
- Chi tiết convention & quy trình: xem [`CLAUDE.md`](CLAUDE.md).
