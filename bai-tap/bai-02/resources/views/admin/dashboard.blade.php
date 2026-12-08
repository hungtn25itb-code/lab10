@extends('admin.layouts.app')

@section('title', 'Tổng quan')
@section('topbar', 'Tổng quan')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">TỔNG QUAN</p>
            <h1>Xin chào, {{ session('admin_name') }}</h1>
            <p class="muted">Quản lý nội dung đang hiển thị trên cửa hàng.</p>
        </div>
    </div>

    <div class="stats-grid">
        <article class="stat-card"><span>Tổng danh mục</span><strong>{{ $categoryCount }}</strong><small>{{ $activeCategoryCount }} đang hiển thị</small></article>
        <article class="stat-card"><span>Tổng thương hiệu</span><strong>{{ $brandCount }}</strong><small>{{ $activeBrandCount }} đang hiển thị</small></article>
    </div>

    <section class="panel quick-links">
        <h2>Quản lý cửa hàng</h2>
        <p class="muted">Thêm, chỉnh sửa hoặc ẩn danh mục và thương hiệu khỏi trang chủ.</p>
        <div class="button-row">
            <a class="button button-primary" href="{{ route('admin.categories.index') }}">Quản lý danh mục</a>
            <a class="button button-outline" href="{{ route('admin.brands.index') }}">Quản lý thương hiệu</a>
        </div>
    </section>
@endsection
