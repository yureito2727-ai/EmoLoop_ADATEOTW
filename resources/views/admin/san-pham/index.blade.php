@extends('layouts.admin')
@section('title', 'Sản phẩm')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Sản phẩm</h2>
    <a href="{{ route('admin.san-pham.create') }}" class="btn btn-warning rounded-pill">+ Thêm sản phẩm</a>
</div>
<form class="d-flex gap-2 mb-3">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo tên…">
    <select name="loai" class="form-select w-auto">
        <option value="">Tất cả danh mục</option>
        @foreach ($loais as $l)
            <option value="{{ $l->id }}" @selected(request('loai') == $l->id)>{{ $l->ten }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary">Lọc</button>
</form>
<div class="table-responsive bg-white rounded-4 p-3">
    <table class="table align-middle">
        <thead><tr><th>Mã</th><th>Tên</th><th>Danh mục</th><th>Giá</th><th>Tồn</th><th>Hiển thị</th><th></th></tr></thead>
        <tbody>
        @forelse ($ds as $sp)
            <tr>
                <td>SP{{ str_pad($sp->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $sp->ten }}</td>
                <td>{{ $sp->loaiSanPham?->ten }}</td>
                <td>{{ number_format($sp->gia, 0, ',', '.') }}đ</td>
                <td>{{ $sp->ton_kho }}</td>
                <td>{{ $sp->hien_thi ? 'Có' : 'Ẩn' }}</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('admin.san-pham.edit', $sp) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                    <form method="POST" action="{{ route('admin.san-pham.destroy', $sp) }}" class="d-inline" onsubmit="return confirm('Xóa sản phẩm này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Xóa</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Không có sản phẩm.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $ds->links('pagination::bootstrap-5') }}
</div>
@endsection