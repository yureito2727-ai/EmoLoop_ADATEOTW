@extends('layouts.admin')
@section('title', 'Đơn hàng')
@section('content')
<h2>Đơn hàng</h2>

@php
    $homNay = now('Asia/Ho_Chi_Minh')->format('Y-m-d');
    $giu = array_filter(['q' => $q, 'dia_chi' => $tuKhoa ?? '', 'ngay' => $ngay, 'pt' => $pt, 'sx' => $sx], fn ($v) => filled($v));
@endphp

{{-- Tìm kiếm và sắp xếp --}}
<form method="GET" action="{{ route('admin.don-hang.index') }}" class="row g-2 align-items-end mb-3">
    @if ($loc) <input type="hidden" name="trang_thai" value="{{ $loc }}"> @endif
    @if (!empty($tuKhoa)) <input type="hidden" name="dia_chi" value="{{ $tuKhoa }}"> @endif
    <div class="col-md-12">
        <label class="form-label" for="q">Tên, email hoặc ID người dùng</label>
        <input id="q" name="q" value="{{ $q }}" class="form-control">
    </div>
    <div class="col-md-3">
        <label class="form-label" for="ngay">Ngày đặt</label>
        <input type="date" id="ngay" name="ngay" value="{{ $ngay }}" class="form-control">
    </div>
    <div class="col-md-2">
        <label class="form-label" for="pt">Thanh toán</label>
        <select id="pt" name="pt" class="form-select" onchange="this.form.submit()">
            <option value="">Tất cả</option>
            <option value="cod" @selected($pt === 'cod')>COD</option>
            <option value="the" @selected($pt === 'the')>Thẻ</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="sx">Sắp xếp</label>
        <select id="sx" name="sx" class="form-select" onchange="this.form.submit()">
            @foreach ($sapXep as $k => [$nhan])
                <option value="{{ $k }}" @selected($sx === $k)>{{ $nhan }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-primary">Tìm</button>
        <a href="{{ route('admin.don-hang.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
    </div>
</form>

<div class="d-flex flex-wrap gap-2 mb-2">
    <a href="{{ route('admin.don-hang.index', array_filter(['trang_thai' => $loc, 'ngay' => $homNay] + $giu)) }}"
       class="btn btn-sm {{ $ngay === $homNay ? 'btn-primary' : 'btn-outline-primary' }}">Hôm nay</a>
</div>

{{-- Lọc theo trạng thái, giữ nguyên tìm kiếm và sắp xếp --}}
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('admin.don-hang.index', $giu) }}" class="btn btn-sm {{ $loc ? 'btn-outline-dark' : 'btn-dark' }}">Tất cả</a>
    @foreach (\App\Models\DonHang::TRANG_THAI as $k => $nhan)
        <a href="{{ route('admin.don-hang.index', ['trang_thai' => $k] + $giu) }}" class="btn btn-sm {{ $loc === $k ? 'btn-dark' : 'btn-outline-dark' }}">{{ $nhan }}</a>
    @endforeach
</div>

<p class="text-muted">Có {{ $ds->total() }} đơn.</p>

<form method="GET" action="{{ route('admin.don-hang.index') }}" class="d-flex flex-wrap gap-2 align-items-center mb-3">
    @if ($loc) <input type="hidden" name="trang_thai" value="{{ $loc }}"> @endif
    @foreach (array_filter(['q' => $q, 'ngay' => $ngay, 'pt' => $pt, 'sx' => $sx], fn ($v) => filled($v)) as $k => $v)
        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
    @endforeach
    <input type="search" name="dia_chi" value="{{ $tuKhoa ?? '' }}" maxlength="100"
           class="form-control" style="max-width:420px"
           placeholder="Tìm theo địa chỉ nhận hàng…" aria-label="Tìm theo địa chỉ nhận hàng">
    <button type="submit" class="btn btn-dark rounded-pill px-4">Tìm</button>
    @if (!empty($tuKhoa))
        <a href="{{ route('admin.don-hang.index', array_filter(['trang_thai' => $loc, 'q' => $q, 'ngay' => $ngay, 'pt' => $pt, 'sx' => $sx], fn ($v) => filled($v))) }}"
           class="btn btn-outline-dark rounded-pill px-3">Xóa tìm kiếm</a>
    @endif
</form>

@if (!empty($tuKhoa))
    <p class="text-muted small">Đang lọc theo địa chỉ chứa “{{ $tuKhoa }}”.</p>
@endif

<div class="table-responsive bg-white rounded-4 p-3">
    <table class="table align-middle">
        <thead><tr><th>Mã đơn</th><th>Người đặt</th><th>Người nhận</th><th>Thanh toán</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Trạng thái</th><th></th></tr></thead>
        <tbody>
        @forelse ($ds as $d)
            <tr>
                <td>#{{ $d->id }}</td>
                <td>{{ $d->user?->name }} (ID {{ $d->user_id }})<div class="small text-muted">{{ $d->user?->email }}</div></td>
                <td>{{ $d->ten_nguoi_nhan }}</td>
                <td>{{ $d->phuong_thuc_thanh_toan === 'the' ? 'Thẻ' : 'COD' }}</td>
                <td>{{ $d->created_at?->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i') }}</td>
                <td>{{ number_format($d->tong_tien, 0, ',', '.') }}đ</td>
                <td>{{ $d->nhan_trang_thai }}</td>
                <td><a href="{{ route('admin.don-hang.show', $d) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">{{ !empty($tuKhoa) ? 'Không có đơn hàng nào có địa chỉ khớp với từ khóa.' : 'Không có đơn hàng.' }}</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $ds->links('pagination::bootstrap-5') }}
</div>
@endsection