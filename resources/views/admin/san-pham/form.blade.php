@extends('layouts.admin')
@section('title', 'Sản phẩm')
@section('content')
<h2>{{ $sp->exists ? 'Sửa' : 'Thêm' }} sản phẩm</h2>
@if ($errors->any())
    <div class="alert alert-danger">@foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>
@endif
<form method="POST" enctype="multipart/form-data" class="bg-white rounded-4 p-4"
      action="{{ $sp->exists ? route('admin.san-pham.update', $sp) : route('admin.san-pham.store') }}">
    @csrf
    @if ($sp->exists) @method('PUT') @endif

    <label class="form-label">Tên sản phẩm</label>
    <input name="ten" class="form-control mb-3" value="{{ old('ten', $sp->ten) }}">

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <label class="form-label">Danh mục</label>
            <select name="loai_san_pham_id" class="form-select">
                @foreach ($loais as $l)
                    <option value="{{ $l->id }}" @selected(old('loai_san_pham_id', $sp->loai_san_pham_id) == $l->id)>{{ $l->ten }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Giá (đ)</label>
            <input type="number" name="gia" min="0" class="form-control" value="{{ old('gia', $sp->exists ? (int) $sp->gia : '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Tồn kho</label>
            <input type="number" name="ton_kho" min="0" class="form-control" value="{{ old('ton_kho', $sp->ton_kho ?? 0) }}">
        </div>
        @foreach (['nhan_vat_id' => ['Nhân vật liên kết', $nhanVats], 'vat_pham_id' => ['Vật phẩm liên kết', $vatPhams]] as $cot => [$nhan, $ds])
            <div class="col-md-6">
                <label class="form-label">{{ $nhan }}</label>
                <select name="{{ $cot }}" class="form-select">
                    <option value="">Không có</option>
                    @foreach ($ds as $x)
                        <option value="{{ $x->id }}" @selected(old($cot, $sp->$cot) == $x->id)>{{ $x->ten }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
    </div>

    <label class="form-label">Mô tả</label>
    <textarea name="mo_ta" rows="3" class="form-control mb-3">{{ old('mo_ta', $sp->mo_ta) }}</textarea>

    <label class="form-label">Ảnh đại diện</label>
    @if ($sp->anh) <img src="{{ asset('storage/'.$sp->anh) }}" width="90" class="d-block mb-2" alt=""> @endif
    <input type="file" name="anh" accept="image/*" class="form-control mb-3">

    <label class="form-label">Ảnh phụ (tối đa 5)</label>
    @if ($sp->exists)
        <div class="d-flex gap-3 flex-wrap mb-2">
            @foreach ($sp->anhPhu as $ap)
                <label><img src="{{ asset('storage/'.$ap->duong_dan) }}" width="90" class="d-block" alt="">
                    <input type="checkbox" name="xoa_anh_phu[]" value="{{ $ap->id }}"> Xóa</label>
            @endforeach
        </div>
    @endif
    <input type="file" name="anh_phu[]" multiple accept="image/*" class="form-control mb-3">

    <input type="hidden" name="hien_thi" value="0">
    <label class="d-block mb-3">
        <input type="checkbox" name="hien_thi" value="1" @checked(old('hien_thi', $sp->exists ? $sp->hien_thi : true))> Hiển thị trên shop
    </label>

    <button class="btn btn-warning rounded-pill">Lưu</button>
    <a href="{{ route('admin.san-pham.index') }}" class="btn btn-link">Hủy</a>
</form>
@endsection