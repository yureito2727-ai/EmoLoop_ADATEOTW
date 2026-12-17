@extends('layouts.admin')

@section('title', $nhanVat->ten)

@section('content')
@php
    $dia = \Illuminate\Support\Facades\Storage::disk('public');
    $soAnh = $nhanVat->soAnhCo();
@endphp

<style>
    .xem-anh { border: 1px solid #e8dce5; border-radius: 12px; padding: 8px; text-align: center; height: 100%; background: #fff; }
    .xem-anh-khung { aspect-ratio: 1 / 1; background: #f4eef3; border-radius: 8px; display: grid; place-items: center; overflow: hidden; margin-bottom: 6px; }
    .xem-anh-khung img { width: 100%; height: 100%; object-fit: contain; }
    .xem-anh-ten { font-weight: 700; font-size: 13px; }
    .xem-anh-file { font-size: 11px; color: #6f5a75; word-break: break-all; }
    .thu-muc > summary { cursor: pointer; font-weight: 700; padding: 10px 14px; border: 1px solid #e8dce5; border-radius: 12px; background: #fff; list-style: none; }
    .thu-muc[open] > summary { border-color: #ff6ec7; }
    .thu-muc > summary::-webkit-details-marker { display: none; }
</style>

{{-- Đầu trang --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <a href="{{ route('admin.nhan-vat.index') }}" class="btn btn-outline-dark btn-sm rounded-pill">← Về danh sách</a>
    <a href="{{ route('admin.nhan-vat.edit', $nhanVat) }}" class="btn btn-dark rounded-pill px-4">Sửa nhân vật</a>
</div>

<div class="card rounded-4 shadow-sm p-4 mb-4">
    <div class="d-flex gap-4 align-items-start flex-wrap">
        @if ($nhanVat->anh)
            <img src="{{ asset('storage/'.$nhanVat->anh) }}?v={{ $dia->exists($nhanVat->anh) ? $dia->lastModified($nhanVat->anh) : 0 }}"
                 alt="{{ $nhanVat->ten }}" class="rounded-circle object-fit-cover" width="140" height="140">
        @else
            <div class="rounded-circle bg-light fw-bold fs-1"
                 style="width:140px;height:140px;display:grid;place-items:center">
                {{ mb_strtoupper(mb_substr($nhanVat->ten, 0, 1)) }}
            </div>
        @endif
        <div class="flex-grow-1">
            <h2 class="mb-1">{{ $nhanVat->ten }}</h2>
            <p class="text-muted small mb-2">Thư mục ảnh: <code>characters/{{ $nhanVat->thu_muc }}/</code></p>
            <p class="mb-2">{{ $nhanVat->mo_ta ?: 'Chưa có mô tả.' }}</p>
            <span class="badge {{ $soAnh === 17 ? 'bg-success' : 'bg-warning text-dark' }}">Ảnh biểu cảm {{ $soAnh }}/17</span>
            <span class="badge bg-info text-dark">{{ $dsChuong->count() }} chương</span>
        </div>
    </div>
</div>

{{-- Ảnh biểu cảm --}}
<div class="card rounded-4 shadow-sm p-4 mb-4">
    <h5 class="mb-1">Ảnh biểu cảm</h5>
    <p class="text-muted small">Bấm vào một thư mục để xem các ảnh biểu cảm bên trong. Bấm vào ảnh để mở ảnh gốc.</p>

    <div class="d-grid gap-2">
        @foreach (\App\Models\NhanVat::nhomAnh() as $ma => $nhom)
            @php
                $coTrongNhom = collect($nhom['anh'])
                    ->filter(fn ($o) => $dia->exists("characters/{$nhanVat->thu_muc}/{$o['duong_dan']}"))
                    ->count();
                $tongNhom = count($nhom['anh']);
            @endphp
            <details class="thu-muc">
                <summary>
                    📁 {{ $ma }}
                    <span class="text-muted fw-normal">· {{ $nhom['ten'] }}</span>
                    <span class="badge {{ $coTrongNhom === $tongNhom ? 'bg-success' : 'bg-warning text-dark' }} float-end">
                        {{ $coTrongNhom }}/{{ $tongNhom }} ảnh
                    </span>
                </summary>
                <div class="row g-3 p-3">
                    @foreach ($nhom['anh'] as $o)
                        @php
                            $duongDan = "characters/{$nhanVat->thu_muc}/{$o['duong_dan']}";
                            $co = $dia->exists($duongDan);
                        @endphp
                        <div class="col-6 col-md-3">
                            <div class="xem-anh">
                                <div class="xem-anh-khung">
                                    @if ($co)
                                        <a href="{{ asset('storage/'.$duongDan) }}?v={{ $dia->lastModified($duongDan) }}" target="_blank" rel="noopener">
                                            <img src="{{ asset('storage/'.$duongDan) }}?v={{ $dia->lastModified($duongDan) }}" alt="{{ $o['nhan'] }}" loading="lazy">
                                        </a>
                                    @else
                                        <span class="text-muted small">Chưa có</span>
                                    @endif
                                </div>
                                <div class="xem-anh-ten">{{ $o['nhan'] }}</div>
                                <div class="xem-anh-file">{{ basename($o['duong_dan']) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </details>
        @endforeach
    </div>
</div>

{{-- Chương và mã giảm giá liên kết --}}
<div class="card rounded-4 shadow-sm p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <h5 class="mb-0">Chương</h5>
        <a href="{{ route('admin.ma-giam.index') }}" class="btn btn-outline-dark btn-sm rounded-pill">Quản lý mã giảm giá</a>
    </div>

    @forelse ($dsChuong as $c)
        @php
            $tk = \App\Support\KiemTraNoiDungChuong::thongKe($c->noiDungMang());
            $dsMa = $maGiamTheoChuong->get($c->id, collect());
        @endphp
        <div class="border rounded-4 p-3 mb-3">
            <div class="d-flex flex-wrap justify-content-between gap-2">
                <div>
                    <b>Chương {{ $c->thu_tu }}: {{ $c->tieu_de }}</b>
                    <span class="badge {{ $c->da_xuat_ban ? 'bg-success' : 'bg-secondary' }}">
                        {{ $c->da_xuat_ban ? 'Đã xuất bản' : 'Bản nháp' }}
                    </span>
                    <div class="small text-muted">
                        @if ($tk['giai_doan'] > 0)
                            {{ $tk['giai_doan'] }} giai đoạn, {{ $tk['cot_moc'] }} cột mốc
                        @else
                            Chưa có kịch bản (JSON)
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-2">
                <div class="small fw-bold mb-1">Mã giảm giá liên kết</div>
                @forelse ($dsMa as $m)
                    <div class="d-flex flex-wrap align-items-center gap-2 small mb-1">
                        <span class="badge bg-warning text-dark fs-6">{{ $m->ma }}</span>
                        <span>Giảm: <b>{{ in_array($m->loai_giam, ['%', 'phan_tram']) ? (float) $m->gia_tri.'%' : number_format($m->gia_tri, 0, ',', '.').'đ' }}</b></span>
                        <span class="badge {{ $m->dang_hoat_dong ? 'bg-success' : 'bg-secondary' }}">{{ $m->dang_hoat_dong ? 'Đang bật' : 'Đã tắt' }}</span>
                        <span class="text-muted">Hết hạn: {{ $m->ngay_het_han?->format('d/m/Y') ?? 'Không giới hạn' }}</span>
                        @if ($m->sanPham)
                            <span class="text-muted">· Áp dụng: {{ $m->sanPham->ten }}</span>
                        @endif
                    </div>
                @empty
                    <div class="small text-muted">Chưa có mã giảm giá.</div>
                @endforelse
            </div>
        </div>
    @empty
        <p class="text-muted mb-0">Nhân vật này chưa có chương nào.</p>
    @endforelse
</div>
@endsection
