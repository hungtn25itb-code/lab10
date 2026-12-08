# Bài 3 — Đăng nhập và đăng xuất quản trị

Xác thực tài khoản quản trị bằng session Laravel, bảo vệ dashboard, giới hạn số lần thử đăng nhập và lưu mật khẩu bằng Laravel Hash.

Các file trong thư mục này là bản sao từ ứng dụng Laravel gốc:
- `app/Http/Controllers/Admin/AdminAuthController.php`
- `app/Http/Controllers/Admin/AdminController.php`
- `app/Http/Middleware/EnsureAdminAuthenticated.php`
- `app/Models/Admin.php`
- `app/Http/Kernel.php`
- `database/migrations/2021_01_01_000000_create_tbl_admin_table.php`
- `database/seeders/AdminSeeder.php`
- `database/seeders/DatabaseSeeder.php`
- `config/shop.php`
- `routes/web.php`

Không dùng MD5 như ví dụ cũ trong giáo trình.
