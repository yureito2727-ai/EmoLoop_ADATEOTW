@extends('layouts.admin')
@section('title', 'Đơn #'.$donHang->id)
@section('content')
<a href="{{ route('admin.don-hang.index') }}">← Danh sách đơn</a>
<h2 class="mt-2">Đơn #{{ $donHang->id }} <span class="badge text-bg-secondary">{{ $donHang->nhan_trang_thai }}</span></h2>
<div class="bg-white rounded-4 p-4">
    <p>
        <strong>{{ $donHang->ten_nguoi_nhan }}</strong> · {{ $donHang->so_dien_thoai }}<br>
        {{ $donHang->dia_chi }}<br>
        Tài khoản: {{ $donHang->user?->email }}<br>
        Thanh toán: {{ $donHang->phuong_thuc_thanh_toan === 'the' ? 'Thẻ ••'.$donHang->the_4_so_cuoi : 'COD' }}
    </p>
    <table class="table">
        @foreach ($donHang->chiTiets as $ct)
            <tr>
                <td>{{ $ct->sanPham?->ten }} × {{ $ct->so_luong }}</td>
                <td class="text-end">{{ number_format($ct->gia * $ct->so_luong, 0, ',', '.') }}đ</td>
            </tr>
        @endforeach
        <tr><td>Tổng giảm (gồm giảm phí ship)</td><td class="text-end">−{{ number_format($donHang->tien_giam, 0, ',', '.') }}đ</td></tr>
        <tr><th>Khách trả (đã gồm phí ship)</th><th class="text-end">{{ number_format($donHang->tong_tien, 0, ',', '.') }}đ</th></tr>
    </table>
    <div class="d-flex gap-2">
        @if ($tiep)
            <form method="POST" action="{{ route('admin.don-hang.tiep', $donHang) }}">
                @csrf @method('PATCH')
                <button class="btn btn-warning">Chuyển sang: {{ \App\Models\DonHang::TRANG_THAI[$tiep] }}</button>
            </form>
        @endif
        @if (in_array($donHang->trang_thai, ['cho_xac_nhan', 'dang_chuan_bi']))
            <form method="POST" action="{{ route('admin.don-hang.huy', $donHang) }}" onsubmit="return confirm('Hủy đơn này?')">
                @csrf @method('PATCH')
                <button class="btn btn-outline-danger">Hủy đơn</button>
            </form>
        @endif
    </div>
</div>
@endsection