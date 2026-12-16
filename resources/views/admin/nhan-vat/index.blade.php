@extends('layouts.admin')
@section('title', 'Nhân vật')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Nhân vật</h2>
        <p class="text-muted mb-0">Nhân vật, ảnh biểu cảm và chương của Emo Loop.</p>
    </div>
    <a href="{{ url('/quan-tri/nhan-vat/tao') }}" class="btn btn-warning fw-bold rounded-pill px-4">+ Thêm nhân vật</a>
</div>

<div class="row g-4">
    @forelse ($dsNhanVat as $nv)
        @php($soAnh = $nv->soAnhCo())
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card h-100 rounded-4 shadow-sm">
                <div class="card-body d-flex gap-3">
                    @if ($nv->anh)
                        <img src="{{ asset('storage/'.$nv->anh) }}" alt="{{ $nv->ten }}"
                             class="rounded-circle object-fit-cover" width="80" height="80">
                    @else
                        <div class="rounded-circle bg-light fw-bold"
                             style="width:80px;height:80px;display:grid;place-items:center">
                            {{ mb_strtoupper(mb_substr($nv->ten, 0, 1)) }}
                        </div>
                    @endif
                    <div class="flex-grow-1">
                        <h5 class="mb-1">{{ $nv->ten }}</h5>
                        <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit($nv->mo_ta, 70) }}</p>
                        <span class="badge {{ $soAnh === 17 ? 'bg-success' : 'bg-warning text-dark' }}">
                            Ảnh {{ $soAnh }}/17
                        </span>
                        <span class="badge bg-info text-dark">{{ $nv->chuongs_count }} chương</span>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="{{ url('/quan-tri/nhan-vat/'.$nv->id) }}" class="btn btn-outline-dark btn-sm rounded-pill">Xem chi tiết</a>
                    <a href="{{ url('/quan-tri/nhan-vat/'.$nv->id.'/sua') }}" class="btn btn-dark btn-sm rounded-pill">Sửa</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center text-muted">Chưa có nhân vật nào. Bấm “Thêm nhân vật” để tạo mới.</p>
    @endforelse
</div>
@endsection
