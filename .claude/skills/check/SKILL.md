---
name: check
description: Chạy "Định nghĩa hoàn thành" của backend ShopGameTayCam — test Laravel phải xanh — trước khi commit/PR. Dùng để xác nhận thay đổi backend sẵn sàng.
---

# Kiểm tra "hoàn thành" trước khi commit (backend)

## Test phải xanh
```bash
docker compose exec app php artisan test
```
- Host **không có PHP** → chạy trong container `app` (stack phải đang chạy: `docker compose up -d`).
- DB `testing` tự tạo trong container mysql (`.docker/mysql/create-testing-database.sh`). Feature test chính ở `tests/Feature/ShopTest.php`.
- Thêm tính năng → thêm/cập nhật test tương ứng.

## Hợp đồng API (xuyên repo)
- Nếu thay đổi chạm field ở `app/Http/Resources/*`, **ghi rõ field đã đổi** để repo frontend cập nhật type ở `src/lib/api.ts` cho khớp.

## Báo cáo
Tóm tắt: test xanh/đỏ, lỗi cụ thể (kèm file/dòng) nếu có. Chỉ kết luận "hoàn thành" khi test xanh và (nếu chạm API) đã ghi chú thay đổi cho frontend.
