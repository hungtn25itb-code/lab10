@extends('admin.layouts.app')

@section('title', 'Danh mục')
@section('topbar', 'Danh mục sản phẩm')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">NỘI DUNG CỬA HÀNG</p>
            <h1>Danh mục sản phẩm</h1>
        </div>
        <a class="button button-primary" href="{{ route('admin.categories.create') }}">+ Thêm danh mục</a>
    </div>

    <section class="panel table-panel">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tên danh mục</th><th>Mô tả</th><th>Trạng thái</th><th class="actions-heading">Thao tác</th></tr></thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="strong-cell">{{ $category->category_name }}</td>
                            <td class="description-cell">{{ $category->category_desc ?: '—' }}</td>
                            <td><span class="status {{ $category->category_status ? 'status-active' : 'status-hidden' }}">{{ $category->category_status ? 'Đang hiển thị' : 'Đang ẩn' }}</span></td>
                            <td class="actions">
                                <a class="table-action" href="{{ route('admin.categories.edit', $category) }}">Sửa</a>
                                <form method="POST" action="{{ route('admin.categories.status', $category) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="table-action" type="submit">{{ $category->category_status ? 'Ẩn' : 'Hiện' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="table-action action-danger" type="submit">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty-cell" colspan="4">Chưa có danh mục nào. Hãy thêm danh mục đầu tiên.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $categories->links() }}</div>
    </section>
@endsection
