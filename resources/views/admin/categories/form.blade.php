@extends('admin.layouts.app')

@section('title', $category->exists ? 'Sửa danh mục' : 'Thêm danh mục')
@section('topbar', 'Danh mục sản phẩm')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">DANH MỤC</p>
            <h1>{{ $category->exists ? 'Chỉnh sửa danh mục' : 'Thêm danh mục mới' }}</h1>
        </div>
        <a class="button button-outline" href="{{ route('admin.categories.index') }}">← Quay lại</a>
    </div>

    <section class="panel form-panel">
        <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <label for="category_name">Tên danh mục <span class="required">*</span></label>
            <input id="category_name" name="category_name" type="text" maxlength="100" value="{{ old('category_name', $category->category_name) }}" required>
            @error('category_name')<span class="field-error">{{ $message }}</span>@enderror

            <label for="category_desc">Mô tả</label>
            <textarea id="category_desc" name="category_desc" rows="5" maxlength="2000">{{ old('category_desc', $category->category_desc) }}</textarea>
            @error('category_desc')<span class="field-error">{{ $message }}</span>@enderror

            <label for="category_status">Trạng thái</label>
            <select id="category_status" name="category_status" required>
                <option value="1" {{ old('category_status', $category->exists ? (int) $category->category_status : 1) == 1 ? 'selected' : '' }}>Hiển thị</option>
                <option value="0" {{ old('category_status', $category->exists ? (int) $category->category_status : 1) == 0 ? 'selected' : '' }}>Ẩn</option>
            </select>

            <div class="button-row">
                <button class="button button-primary" type="submit">{{ $category->exists ? 'Lưu thay đổi' : 'Thêm danh mục' }}</button>
                <a class="button button-quiet" href="{{ route('admin.categories.index') }}">Hủy</a>
            </div>
        </form>
    </section>
@endsection
