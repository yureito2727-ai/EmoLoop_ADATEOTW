@extends('layouts.admin')
@section('title', 'Đơn hàng')
@section('content')
<h2>Đơn hàng</h2>
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('admin.don-hang.index') }}" class="btn btn-sm {{ $loc ? 'btn-outline-dark' : 'btn-dark' }}">Tất cả</a>
    @foreach (\App\Models\DonHang::TRANG_THAI as $k => $nhan)
        <a href="{{ route('admin.don-hang.index', ['trang_thai' => $k]) }}" class="btn btn-sm {{ $loc === $k ? 'btn-dark' : 'btn-outline-dark' }}">{{ $nhan }}</a>
    @endforeach
</div>
<div class="table-responsive bg-white rounded-4 p-3">
    <table class="table align-middle">
        <thead><tr><th>Mã đơn</th><th>Người nhận</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Trạng thái</th><th></th></tr></thead>
        <tbody>
        @forelse ($ds as $d)
            <tr>
                <td>#{{ $d->id }}</td>
                <td>{{ $d->ten_nguoi_nhan }}</td>
                <td>{{ $d->created_at?->format('d/m/Y H:i') }}</td>
                <td>{{ number_format($d->tong_tien, 0, ',', '.') }}đ</td>
                <td>{{ $d->nhan_trang_thai }}</td>
                <td><a href="{{ route('admin.don-hang.show', $d) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">Không có đơn hàng.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $ds->links('pagination::bootstrap-5') }}
</div>
@endsection