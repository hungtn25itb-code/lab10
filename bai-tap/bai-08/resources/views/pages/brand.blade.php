@extends('layouts.store')

@section('title', $brand->brand_name)

@section('content')
    <div class="breadcrumb"><a href="{{ route('home') }}">Trang chủ</a><span>/</span><span>Thương hiệu</span></div>
    <section class="detail-panel">
        <p class="eyebrow">THƯƠNG HIỆU</p>
        <h1>{{ $brand->brand_name }}</h1>
        <p class="detail-copy">{{ $brand->brand_desc ?: 'Khám phá các sản phẩm từ thương hiệu này.' }}</p>
    </section>
    <div class="empty-state product-placeholder">
        Danh sách sản phẩm sẽ được bổ sung ở các bài thực hành tiếp theo.
    </div>
@endsection
