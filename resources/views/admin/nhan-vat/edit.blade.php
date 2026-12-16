@extends('layouts.admin')

@section('title', 'Sửa nhân vật')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">Sửa nhân vật: {{ $nhanVat->ten }}</h2>
        <p class="text-muted mb-0">Thông tin, ảnh biểu cảm và chương của nhân vật.</p>
    </div>
    <a href="{{ route('admin.nhan-vat.index') }}" class="btn btn-outline-dark rounded-pill px-4">← Về danh sách</a>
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

<div class="card rounded-4 shadow-sm p-4 mb-4 text-muted" style="max-width:640px">
    <h5 class="mb-1">Ảnh biểu cảm</h5>
    <p class="mb-0">Sẽ làm ở bước 3 (17 ô ảnh: bt, hy, no, ai, o).</p>
</div>

<div class="card rounded-4 shadow-sm p-4 text-muted" style="max-width:640px">
    <h5 class="mb-1">Chương</h5>
    <p class="mb-0">Sẽ làm ở bước 4 (thêm chương, gắn file JSON).</p>
</div>
@endsection
