@extends('layouts.admin')

@section('title', 'Thêm nhân vật')

@section('content')
<div class="mb-4">
    <h2 class="mb-0">Thêm nhân vật</h2>
    <p class="text-muted mb-0">Nhập thông tin cơ bản. Ảnh biểu cảm và chương thêm ở trang Sửa sau khi lưu.</p>
</div>

<form method="POST" action="{{ route('admin.nhan-vat.store') }}" enctype="multipart/form-data"
      class="card rounded-4 shadow-sm p-4" style="max-width:640px">
    @csrf
    @include('admin.nhan-vat._form', ['nhanVat' => null])
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-dark rounded-pill px-4">Lưu và tiếp tục</button>
        <a href="{{ route('admin.nhan-vat.index') }}" class="btn btn-outline-dark rounded-pill px-4">Hủy</a>
    </div>
</form>
@endsection
