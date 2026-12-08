@extends('admin.layouts.app')

@section('title', $brand->exists ? 'Sửa thương hiệu' : 'Thêm thương hiệu')
@section('topbar', 'Thương hiệu sản phẩm')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">THƯƠNG HIỆU</p>
            <h1>{{ $brand->exists ? 'Chỉnh sửa thương hiệu' : 'Thêm thương hiệu mới' }}</h1>
        </div>
        <a class="button button-outline" href="{{ route('admin.brands.index') }}">← Quay lại</a>
    </div>

    <section class="panel form-panel">
        <form method="POST" action="{{ $brand->exists ? route('admin.brands.update', $brand) : route('admin.brands.store') }}">
            @csrf
            @if ($brand->exists)
                @method('PUT')
            @endif

            <label for="brand_name">Tên thương hiệu <span class="required">*</span></label>
            <input id="brand_name" name="brand_name" type="text" maxlength="100" value="{{ old('brand_name', $brand->brand_name) }}" required>
            @error('brand_name')<span class="field-error">{{ $message }}</span>@enderror

            <label for="brand_desc">Mô tả</label>
            <textarea id="brand_desc" name="brand_desc" rows="5" maxlength="2000">{{ old('brand_desc', $brand->brand_desc) }}</textarea>
            @error('brand_desc')<span class="field-error">{{ $message }}</span>@enderror

            <label for="brand_status">Trạng thái</label>
            <select id="brand_status" name="brand_status" required>
                <option value="1" {{ old('brand_status', $brand->exists ? (int) $brand->brand_status : 1) == 1 ? 'selected' : '' }}>Hiển thị</option>
                <option value="0" {{ old('brand_status', $brand->exists ? (int) $brand->brand_status : 1) == 0 ? 'selected' : '' }}>Ẩn</option>
            </select>

            <div class="button-row">
                <button class="button button-primary" type="submit">{{ $brand->exists ? 'Lưu thay đổi' : 'Thêm thương hiệu' }}</button>
                <a class="button button-quiet" href="{{ route('admin.brands.index') }}">Hủy</a>
            </div>
        </form>
    </section>
@endsection
