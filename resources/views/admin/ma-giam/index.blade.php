@extends('layouts.admin')
@section('title', 'Mã giảm giá')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Mã giảm giá</h2>
    <a href="{{ route('admin.ma-giam.create') }}" class="btn btn-warning rounded-pill">+ Thêm mã</a>
</div>
<div class="table-responsive bg-white rounded-4 p-3">
    <table class="table align-middle">
        <thead><tr><th>Mã</th><th>Mức giảm</th><th>Sản phẩm</th><th>Nhận khi qua</th><th>Hết hạn</th><th>Trạng thái</th><th></th></tr></thead>
        <tbody>
        @forelse ($ds as $m)
            <tr>
                <td><strong>{{ $m->ma }}</strong></td>
                <td>{{ in_array($m->loai_giam, ['%', 'phan_tram']) ? (float) $m->gia_tri.'%' : number_format($m->gia_tri, 0, ',', '.').'đ' }}</td>
                <td>{{ $m->sanPham?->ten ?? '—' }}</td>
                <td>{{ $chuongs[$m->chuong_id]->tieu_de ?? 'Chưa gắn' }}</td>
                <td>{{ $m->ngay_het_han?->format('d/m/Y') ?? 'Không hạn' }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.ma-giam.bat-tat', $m) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-sm {{ $m->dang_hoat_dong ? 'btn-success' : 'btn-secondary' }}">{{ $m->dang_hoat_dong ? 'Đang bật' : 'Đã tắt' }}</button>
                    </form>
                </td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('admin.ma-giam.edit', $m) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                    <form method="POST" action="{{ route('admin.ma-giam.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Xóa mã này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Xóa</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Chưa có mã.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection