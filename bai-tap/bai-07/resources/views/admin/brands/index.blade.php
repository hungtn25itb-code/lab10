@extends('admin.layouts.app')

@section('title', 'Thương hiệu')
@section('topbar', 'Thương hiệu sản phẩm')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">NỘI DUNG CỬA HÀNG</p>
            <h1>Thương hiệu</h1>
        </div>
        <a class="button button-primary" href="{{ route('admin.brands.create') }}">+ Thêm thương hiệu</a>
    </div>

    <section class="panel table-panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tên thương hiệu</th><th>Mô tả</th><th>Trạng thái</th><th class="actions-heading">Thao tác</th></tr></thead>
                <tbody>
                    @forelse ($brands as $brand)
                        <tr>
                            <td class="strong-cell">{{ $brand->brand_name }}</td>
                            <td class="description-cell">{{ $brand->brand_desc ?: '—' }}</td>
                            <td><span class="status {{ $brand->brand_status ? 'status-active' : 'status-hidden' }}">{{ $brand->brand_status ? 'Đang hiển thị' : 'Đang ẩn' }}</span></td>
                            <td class="actions">
                                <a class="table-action" href="{{ route('admin.brands.edit', $brand) }}">Sửa</a>
                                <form method="POST" action="{{ route('admin.brands.status', $brand) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="table-action" type="submit">{{ $brand->brand_status ? 'Ẩn' : 'Hiện' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" onsubmit="return confirm('Bạn có chắc muốn xóa thương hiệu này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="table-action action-danger" type="submit">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty-cell" colspan="4">Chưa có thương hiệu nào. Hãy thêm thương hiệu đầu tiên.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $brands->links() }}</div>
    </section>
@endsection
