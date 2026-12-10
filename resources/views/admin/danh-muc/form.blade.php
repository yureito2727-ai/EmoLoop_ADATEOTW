@extends('layouts.admin')
@section('title', 'Danh mục')

@section('content')
<h2>{{ $loaiSanPham->exists ? 'Sửa' : 'Thêm' }} danh mục</h2>

<form method="POST" class="bg-white rounded-4 p-4"
      action="{{ $loaiSanPham->exists ? route('admin.danh-muc.update', $loaiSanPham) : route('admin.danh-muc.store') }}">
    @csrf
    @if ($loaiSanPham->exists) @method('PUT') @endif

    <label class="form-label" for="ten">Tên danh mục</label>
    <input id="ten" name="ten" class="form-control @error('ten') is-invalid @enderror"
           value="{{ old('ten', $loaiSanPham->ten) }}">
    @error('ten') <div class="invalid-feedback">{{ $message }}</div> @enderror

    <label class="form-label mt-3" for="mo_ta">Mô tả</label>
    <textarea id="mo_ta" name="mo_ta" rows="3" class="form-control">{{ old('mo_ta', $loaiSanPham->mo_ta) }}</textarea>

    <button class="btn btn-warning rounded-pill mt-3">Lưu</button>
    <a href="{{ route('admin.danh-muc.index') }}" class="btn btn-link mt-3">Hủy</a>
</form>
@endsection