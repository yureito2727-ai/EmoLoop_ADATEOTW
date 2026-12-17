@extends('layouts.admin')

@section('title', 'Sửa nhân vật')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Sửa nhân vật: {{ $nhanVat->ten }}</h2>
        <p class="text-muted mb-0">Thông tin, ảnh biểu cảm và chương của nhân vật.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.nhan-vat.show', $nhanVat) }}" class="btn btn-outline-dark rounded-pill px-4">Xem chi tiết</a>
        <a href="{{ route('admin.nhan-vat.index') }}" class="btn btn-outline-dark rounded-pill px-4">← Về danh sách</a>
    </div>
</div>

<form method="POST" action="{{ route('admin.nhan-vat.update', $nhanVat) }}" enctype="multipart/form-data"
      class="card rounded-4 shadow-sm p-4 mb-4" style="max-width:640px">
    @csrf
    @method('PUT')
    <h5 class="mb-3">Thông tin</h5>
    @include('admin.nhan-vat._form', ['nhanVat' => $nhanVat])
    <div>
        <button type="submit" class="btn btn-dark rounded-pill px-4">Lưu thông tin</button>
    </div>
</form>

@include('admin.nhan-vat._anh-bieu-cam', ['nhanVat' => $nhanVat])

@include('admin.nhan-vat._chuong', ['nhanVat' => $nhanVat])
@endsection
