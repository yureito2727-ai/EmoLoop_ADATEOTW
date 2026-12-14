@extends('layouts.admin')
@section('title', 'Thống kê')
@section('content')
<h2>Thống kê</h2>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="rounded-4 p-3" style="background:#c1dbff">Doanh thu<div class="fs-4 fw-bold">{{ number_format($doanhThu, 0, ',', '.') }}đ</div></div></div>
    <div class="col-md-4"><div class="rounded-4 p-3" style="background:#ffd3c2">Đơn hợp lệ<div class="fs-4 fw-bold">{{ $soDon }}</div></div></div>
    <div class="col-md-4"><div class="rounded-4 p-3" style="background:#fff0a8">Sản phẩm đã bán<div class="fs-4 fw-bold">{{ $soSanPham }}</div></div></div>
</div>

@php $max = max(1, max($theoThang)); @endphp
<div class="bg-white rounded-4 p-3">
    <strong>Doanh thu 12 tháng gần nhất</strong>
    <div class="table-responsive">
        <div class="d-flex align-items-end gap-2 mt-3 border-bottom border-2 border-dark px-2" style="height:180px;min-width:600px">
            @foreach ($theoThang as $thang => $tien)
                <div class="flex-fill text-center small fw-bold">
                    {{ $tien > 0 ? intdiv($tien, 1000) . 'k' : '' }}
                    <div class="rounded-top mx-auto" style="height:{{ max(4, $tien / $max * 130) }}px;background:linear-gradient(#ff6ec7,#ffd95a)"></div>
                </div>
            @endforeach
        </div>
        <div class="d-flex gap-2 px-2 pt-1 small fw-bold" style="min-width:600px">
            @foreach ($theoThang as $thang => $tien)
                <span class="flex-fill text-center">{{ \Carbon\Carbon::createFromFormat('Y-m', $thang)->format('m/y') }}</span>
            @endforeach
        </div>
    </div>
</div>
@endsection
