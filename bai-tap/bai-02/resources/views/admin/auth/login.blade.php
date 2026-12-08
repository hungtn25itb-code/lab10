<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập quản trị · Mộc & Màu</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">
    <main class="login-card">
        <a class="brand-mark" href="{{ route('home') }}">MỘC <span>&</span> MÀU</a>
        <p class="eyebrow">KHU VỰC QUẢN TRỊ</p>
        <h1>Đăng nhập</h1>
        <p class="form-intro">Đăng nhập để quản lý danh mục và thương hiệu.</p>

        @if ($errors->any())
            <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <label for="admin_email">Email</label>
            <input id="admin_email" name="admin_email" type="email" value="{{ old('admin_email') }}" autocomplete="username" required autofocus>
            @error('admin_email')<span class="field-error">{{ $message }}</span>@enderror

            <label for="admin_password">Mật khẩu</label>
            <input id="admin_password" name="admin_password" type="password" autocomplete="current-password" required>
            @error('admin_password')<span class="field-error">{{ $message }}</span>@enderror

            <button class="button button-primary button-full" type="submit">Đăng nhập</button>
        </form>
        <a class="back-link" href="{{ route('home') }}">← Quay lại cửa hàng</a>
    </main>
</body>
</html>
