@extends('layouts.store')

@section('title', $category->category_name)

@section('content')
    <div class="breadcrumb"><a href="{{ route('home') }}">Trang chủ</a><span>/</span><span>Danh mục</span></div>
    <section class="detail-panel">
        <p class="eyebrow">DANH MỤC SẢN PHẨM</p>
        <h1>{{ $category->category_name }}</h1>
        <p class="detail-copy">{{ $category->category_desc ?: 'Thông tin về các sản phẩm thuộc danh mục này.' }}</p>
    </section>
    <div class="empty-state product-placeholder">
        Danh sách sản phẩm sẽ được bổ sung ở các bài thực hành tiếp theo.
    </div>
@endsection
