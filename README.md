# Mộc & Màu — bài thực hành Laravel 1–8

Ứng dụng gồm giao diện cửa hàng, đăng nhập quản trị, quản lý danh mục và thương hiệu. Các danh mục/thương hiệu bật trạng thái hiển thị sẽ xuất hiện ở trang chủ và thanh điều hướng. Phần sản phẩm chưa nằm trong phạm vi bài 1–8.

## Cấu hình khi có bộ Laravel 8 đã cài dependency

1. Tạo database MySQL tên `laravel`, sao chép `.env.example` thành `.env` và điền thông tin database.
2. Đặt `ADMIN_NAME`, `ADMIN_EMAIL` và `ADMIN_PASSWORD` trong `.env`. Mật khẩu quản trị phải có ít nhất 12 ký tự; không dùng mật khẩu mặc định.
3. Chạy `php artisan key:generate`, `php artisan migrate` và `php artisan db:seed`.
4. Chạy ứng dụng bằng `php artisan serve`; trang cửa hàng ở `/`, trang đăng nhập quản trị ở `/admin/login`.

Seeder tạo hoặc cập nhật tài khoản quản trị từ các biến môi trường và lưu mật khẩu bằng Laravel Hash. Đăng nhập dùng session Laravel, có CSRF protection và giới hạn thử đăng nhập; không dùng MD5 như một số ví dụ cũ trong giáo trình.

## Lưu ý phiên bản và cài đặt

Mã nguồn giữ cấu trúc Laravel 8 theo giáo trình. PHP XAMPP hiện có là 8.0.30. Khi tạo bộ khung, Composer chặn cài `laravel/framework ^8.75` do các security advisory hiện hành; dependency/vendor vì vậy chưa được cài và ứng dụng chưa thể chạy trong môi trường này. Không tắt kiểm tra advisory để ép cài một framework đã hết hỗ trợ. Hãy dùng một môi trường Laravel 8 được tổ chức chấp thuận cho mục đích học tập, hoặc nâng PHP/framework lên phiên bản còn được hỗ trợ trước khi triển khai thật.
