@extends('layouts.admin')
@section('title', 'Danh mục')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Danh mục</h2>
    <a href="{{ route('admin.danh-muc.create') }}" class="btn btn-warning rounded-pill">+ Thêm danh mục</a>
</div>

<div class="table-responsive bg-white rounded-4 p-3">
    <table class="table align-middle mb-0">
        <thead><tr><th>Tên</th><th>Mô tả</th><th>Số sản phẩm</th><th></th></tr></thead>
        <tbody>
        @forelse ($danhMuc as $dm)
            <tr>
                <td>{{ $dm->ten }}</td>
                <td>{{ $dm->mo_ta }}</td>
                <td>{{ $soLuong[$dm->id] ?? 0 }}</td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('admin.danh-muc.edit', $dm) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                    <form method="POST" action="{{ route('admin.danh-muc.destroy', $dm) }}" class="d-inline"
                          onsubmit="return confirm('Xóa danh mục này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Xóa</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">Chưa có danh mục.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection