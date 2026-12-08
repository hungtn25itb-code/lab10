<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Mộc & Màu') · Mộc & Màu</title>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand-mark" href="{{ route('home') }}">MỘC <span>&</span> MÀU</a>
            <nav class="main-nav" aria-label="Điều hướng chính">
                <a href="{{ route('home') }}">Trang chủ</a>
                <a href="{{ route('home') }}#categories">Danh mục</a>
                <a href="{{ route('home') }}#brands">Thương hiệu</a>
                <a class="admin-link" href="{{ route('admin.login') }}">Quản trị</a>
            </nav>
        </div>
    </header>

    <main class="container page-grid">
        <section class="page-content">
            @yield('content')
        </section>
        <aside class="store-sidebar">
            <div class="sidebar-card">
                <h2>Danh mục</h2>
                @forelse ($categories as $category)
                    <a class="sidebar-link" href="{{ route('category.show', $category) }}">{{ $category->category_name }}</a>
                @empty
                    <p class="muted">Chưa có danh mục được hiển thị.</p>
                @endforelse
            </div>
            <div class="sidebar-card">
                <h2>Thương hiệu</h2>
                @forelse ($brands as $brand)
                    <a class="sidebar-link" href="{{ route('brand.show', $brand) }}">{{ $brand->brand_name }}</a>
                @empty
                    <p class="muted">Chưa có thương hiệu được hiển thị.</p>
                @endforelse
            </div>
        </aside>
    </main>

    <footer class="site-footer">
        <div class="container">Mộc & Màu · Cửa hàng trực tuyến</div>
    </footer>
</body>
</html>
