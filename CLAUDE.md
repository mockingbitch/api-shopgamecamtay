# ShopGameTayCam — Backend (Laravel API + Admin)

Service backend cho web bán **game & tay cầm** (Nintendo, Switch, phụ kiện), **ưu tiên SEO** để bán hàng.
Repo này vừa cung cấp **API JSON** (`/api`) cho storefront, vừa chạy **dashboard admin** (Filament) tại `/admin`.

> **Storefront Next.js là repo riêng** (ship độc lập), là client tiêu thụ API qua HTTP. Repo này không chứa frontend.
> Điểm khớp nối duy nhất giữa hai repo là **hợp đồng API** (xem mục bên dưới).

## Stack
- Laravel 13, PHP 8.4 — chạy qua **Docker (nginx + php-fpm + mysql)**, máy host không cần PHP/Composer.
- **Filament v5** cho admin panel (`app/Filament/Resources/...`).
- **Sanctum** cho auth API (khu vực cần đăng nhập sau này).
- MySQL trong container. Web (nginx) ở cổng **8800** (`APP_PORT` trong `.env`).
- Hạ tầng Docker: `compose.yaml` ở gốc + Dockerfile/conf trong `.docker/{php,nginx,mysql}/`.

## ⚠️ Mọi lệnh chạy QUA Docker (không có PHP trên host)
```bash
docker compose up -d --build              # bật nginx + php-fpm + mysql
docker compose exec app php artisan <cmd> # artisan
docker compose exec app composer <cmd>    # composer
docker compose exec app php artisan test  # chạy test (DB "testing" tự tạo trong container mysql)
docker compose down                       # tắt   |   docker compose logs -f   # log
```
> Khuyến nghị: `alias dc='docker compose'` → `dc exec app php artisan ...`. Chạy app + seed nhanh: skill `/run-dev`.

## Domain (ecommerce)
- Models: `Category`, `Brand`, `Product`, `Order`, `OrderItem` (trong `app/Models`).
- **Giá lưu bằng số nguyên VND** (đồng) — không dùng float. `Product` có accessor
  `final_price`, `on_sale`, `in_stock`, `image_url`, `image_urls`.
- `Product->image` và `images[]` chấp nhận cả URL đầy đủ (vd ảnh seed picsum) lẫn path
  trong storage (ảnh upload qua Filament) — accessor tự chuẩn hoá.
- **Đa ngôn ngữ (VN + EN)** qua `spatie/laravel-translatable` (cột JSON `{vi,en}`):
  - `Product`: `name`, `short_description`, `description`, `meta_title`, `meta_description`.
  - `Category`: `name`, `description`, `meta_title`, `meta_description`.
  - KHÔNG dịch: `slug` (1 slug chung), `Brand.name`, `Product.specs`, giá.
  - Accessor `$model->name`… tự resolve theo `app()->getLocale()` (fallback **vi**, xem
    `config/translatable.php`). Khi thêm field dịch được: thêm vào `$translatable` của model
    + migration JSON. Admin nhập VN/EN qua Tabs trong Filament form.

## API (cho storefront) — prefix `/api`, công khai, chỉ đọc
- Định nghĩa ở `routes/api.php`; controller trong `app/Http/Controllers/Api`.
- Trả dữ liệu qua **API Resource** (`app/Http/Resources`): `ProductResource`, `CategoryResource`.
- Endpoints: `GET /api/products` (lọc: `category`, `featured`, `condition`, `search`, `per_page`),
  `GET /api/products/{slug}`, `GET /api/categories`, `GET /api/categories/{slug}`.
- Controller luôn `->active()` và eager-load `brand`, `category` để tránh N+1 và lộ sản phẩm ẩn.
- **Ngôn ngữ**: mọi endpoint nhận `?lang=vi|en` (hoặc header `Accept-Language`); không xác định
  được → `vi`. Resolve bởi `App\Http\Middleware\SetLocale` (nhóm `api`). Field nội dung trả về là
  **string đã theo locale** — *shape không đổi*, chỉ đổi giá trị.

### ⚠️ Hợp đồng API là điểm khớp nối XUYÊN REPO
Hình dạng JSON của **API Resource** phải **khớp tuyệt đối** với **types** ở repo frontend
(`src/lib/api.ts`). Hai repo độc lập, **không có cơ chế tự đồng bộ** — đổi field trong Resource thì
**ghi rõ thay đổi** (tên field, kiểu, nullable) để repo storefront cập nhật type tương ứng.

> **Đa ngôn ngữ (cho storefront):** thêm `?lang=vi|en` khi gọi API (vd trang `/en` gọi
> `/api/products?lang=en`). Các field `name`, `short_description`, `description`, `meta_title`,
> `meta_description` (Product) và `name`, `description`, `meta_*` (Category) **vẫn là `string`** —
> chỉ đổi giá trị theo locale, nên **type hiện có dùng lại được**, không cần sửa. Storefront nên
> luôn truyền `?lang` rõ ràng (đừng phụ thuộc Accept-Language để tránh sai locale khi SSR/cache).

## Admin (Filament v5)
- Cấu trúc: `app/Filament/Resources/<Model>/` gồm `Resource.php`, `Schemas/<Model>Form.php`,
  `Tables/<Model>sTable.php`, `Pages/`.
- Tạo resource mới: `docker compose exec app php artisan make:filament-resource <Model> --generate`, rồi sửa form/table
  (cột JSON như `specs` dùng `KeyValue`, mảng URL ảnh dùng `TagsInput`; tiền tệ `->money('VND')`).
- **Truy cập panel**: chỉ user `is_admin = true` (xem `User::canAccessPanel()`). Khách hàng đăng ký
  (`is_admin=false`) bị chặn — đừng nới lỏng điều này.

## Bảo mật — bắt buộc
- Endpoint ghi (POST/PUT/DELETE) phải qua `auth:sanctum` + Policy/validation. API hiện tại chỉ đọc.
- Luôn `validate()` input; không trust dữ liệu client (đặc biệt giá, số lượng → tính lại ở server).
- Không trả field nhạy cảm trong Resource. Không commit `.env`.

## Migration & seed
- Tài khoản admin mẫu (sau seed): **admin@shopgametaycam.test / password** (`is_admin=true`) — đổi ngay.
- `docker compose exec app php artisan migrate:fresh --seed` để dựng lại DB + dữ liệu mẫu (`CatalogSeeder`).
- Dữ liệu mẫu: 4 danh mục, 4 hãng, 15 sản phẩm Nintendo/Switch.

## Test
- `docker compose exec app php artisan test` — feature test ở `tests/Feature/ShopTest.php` (API shape, ẩn sản phẩm inactive,
  render admin, chặn non-admin). Thêm test khi thêm tính năng.

## CORS
- `config/cors.php` cho phép origin `FRONTEND_URL` (mặc định http://localhost:3000). Đặt đúng domain
  storefront khi deploy. SSR phía Next.js gọi server-to-server nên không bị CORS.

## Quy ước chung
- Trả lời, comment, nội dung hướng người dùng: **tiếng Việt**.
- Giá = **số nguyên VND**; luôn tính lại giá/tổng tiền ở server, không tin client.
- Ưu tiên **tái sử dụng** pattern sẵn có (API Resource, accessor model, Filament `--generate`) hơn viết mới.

## Git & commit
- Tạo nhánh riêng cho mỗi thay đổi (vd `feat/...`, `fix/...`); **chỉ commit/push khi được yêu cầu**.
- Trước khi commit, chạy "Định nghĩa hoàn thành" (skill `/check`).
- Commit message: **tiếng Việt**, ngắn gọn, thể mệnh lệnh (vd `Thêm filter condition cho /api/products`).
- **Không commit `.env`** (đã có trong `.gitignore`) hay bất kỳ secret/khoá nào.
- Thay đổi chạm hợp đồng API → ghi chú rõ field thay đổi để repo storefront đồng bộ type.

## Định nghĩa "hoàn thành"
- `docker compose exec app php artisan test` **xanh** (skill `/check`).
- Thay đổi liên quan API: đã ghi chú field thay đổi cho repo storefront.

## Agents & Skills có sẵn (.claude/)
| Khi cần | Agent | Skill |
|---------|-------|-------|
| Quyết định kiến trúc, mô hình dữ liệu, hợp đồng API | `architect` | — |
| Việc backend: API, migration, Filament, Sanctum | `laravel-backend` | `/add-catalog-entity` |
| Review bug & bảo mật (ecommerce) | `code-reviewer` | — |
| Chạy backend (Docker) | — | `/run-dev` |
| Kiểm tra "hoàn thành" trước commit | — | `/check` |
