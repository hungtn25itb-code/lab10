<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Quản trị') · Mộc & Màu</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-page">
    <aside class="admin-sidebar">
        <a class="brand-mark" href="{{ route('admin.dashboard') }}">MỘC <span>&</span> MÀU</a>
        <p class="sidebar-caption">QUẢN TRỊ CỬA HÀNG</p>
        <nav class="admin-nav" aria-label="Quản trị">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Tổng quan</a>
            <a class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Danh mục</a>
            <a class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}" href="{{ route('admin.brands.index') }}">Thương hiệu</a>
        </nav>
        <a class="store-link" href="{{ route('home') }}">← Xem cửa hàng</a>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <span>@yield('topbar', 'Bảng điều khiển')</span>
            <div class="admin-user">
                <span>{{ session('admin_name') }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="text-button" type="submit">Đăng xuất</button>
                </form>
            </div>
        </header>
        <main class="admin-content">
            @if (session('status'))
                <div class="alert alert-success" role="status">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error" role="alert">{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
