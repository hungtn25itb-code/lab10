@extends('layouts.store')

@section('title', 'Trang chủ')

@section('content')
    <section class="hero">
        <p class="eyebrow">BỘ SƯU TẬP CỦA CHÚNG TÔI</p>
        <h1>Tìm món đồ<br><span>hợp với bạn.</span></h1>
        <p class="hero-copy">Khám phá các danh mục và thương hiệu đang được giới thiệu tại cửa hàng.</p>
        <a class="button button-light" href="#categories">Khám phá cửa hàng</a>
        <div class="hero-orbit" aria-hidden="true"><span>01</span></div>
    </section>

    <section class="content-section" id="categories">
        <div class="section-heading">
            <div>
                <p class="eyebrow">KHÁM PHÁ</p>
                <h2>Danh mục sản phẩm</h2>
            </div>
            <span class="item-count">{{ $categories->count() }} danh mục</span>
        </div>
        <div class="card-grid">
            @forelse ($categories as $category)
                <a class="category-card" href="{{ route('category.show', $category) }}">
                    <span class="card-index">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <h3>{{ $category->category_name }}</h3>
                    <p>{{ $category->category_desc ?: 'Khám phá bộ sưu tập trong danh mục này.' }}</p>
                    <span class="card-arrow" aria-hidden="true">↗</span>
                </a>
            @empty
                <div class="empty-state">Danh mục sẽ xuất hiện ở đây khi được thêm từ trang quản trị.</div>
            @endforelse
        </div>
    </section>

    <section class="content-section brand-section" id="brands">
        <div class="section-heading">
            <div>
                <p class="eyebrow">ĐỐI TÁC</p>
                <h2>Thương hiệu nổi bật</h2>
            </div>
            <span class="item-count">{{ $brands->count() }} thương hiệu</span>
        </div>
        <div class="brand-list">
            @forelse ($brands as $brand)
                <a class="brand-pill" href="{{ route('brand.show', $brand) }}">
                    <span>{{ $brand->brand_name }}</span>
                    <span aria-hidden="true">↗</span>
                </a>
            @empty
                <div class="empty-state">Thương hiệu sẽ xuất hiện ở đây khi được bật hiển thị trong trang quản trị.</div>
            @endforelse
        </div>
    </section>
@endsection
