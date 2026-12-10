@extends('layouts.admin')
@section('title', 'Mã giảm giá')
@section('content')
<h2>{{ $ma->exists ? 'Sửa' : 'Thêm' }} mã giảm giá</h2>
@if ($errors->any())
    <div class="alert alert-danger">@foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>
@endif

@php
    $nvChon = old('nhan_vat_loc', $chuongs->firstWhere('id', $ma->chuong_id)?->nhan_vat_id);
    $loai = old('loai_giam', $ma->loai_giam ?? '%');
@endphp

<form method="POST" class="bg-white rounded-4 p-4" action="{{ $ma->exists ? route('admin.ma-giam.update', $ma) : route('admin.ma-giam.store') }}">
    @csrf
    @if ($ma->exists) @method('PUT') @endif

    <label class="form-label" for="ma">Mã</label>
    <input name="ma" id="ma" class="form-control mb-3" value="{{ old('ma', $ma->ma) }}">

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label" for="loai_giam">Kiểu giảm</label>
            <select name="loai_giam" id="loai_giam" class="form-select">
                <option value="%">Phần trăm (%)</option>
                <option value="tien" @selected(! in_array($loai, ['%', 'phan_tram']))>Số tiền (đ)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="gia_tri">Giá trị</label>
            <input type="number" name="gia_tri" id="gia_tri" min="1" class="form-control" value="{{ old('gia_tri', $ma->exists ? (float) $ma->gia_tri : '') }}">
        </div>
    </div>

    <label class="form-label" for="san_pham_id">Sản phẩm được giảm</label>
    <select name="san_pham_id" id="san_pham_id" class="form-select mb-3">
        @foreach ($sanPhams as $sp)
            <option value="{{ $sp->id }}" @selected(old('san_pham_id', $ma->san_pham_id) == $sp->id)>{{ $sp->ten }}</option>
        @endforeach
    </select>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <label class="form-label" for="nv">Nhân vật</label>
            <select name="nhan_vat_loc" id="nv" class="form-select">
                <option value="">Chưa gắn</option>
                @foreach ($nhanVats as $nv)
                    <option value="{{ $nv->id }}" @selected($nvChon == $nv->id)>{{ $nv->ten }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="chuong">Nhận khi qua chương</label>
            <select name="chuong_id" id="chuong" class="form-select">
                <option value="">-- Chọn chương --</option>
                @foreach ($chuongs as $c)
                    <option value="{{ $c->id }}" data-nv="{{ $c->nhan_vat_id }}" @selected(old('chuong_id', $ma->chuong_id) == $c->id)>Chương {{ $c->thu_tu }}: {{ $c->tieu_de }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <label class="form-label" for="dieu_kien">Dòng điều kiện hiện trên shop (để trống sẽ tự điền theo chương)</label>
    <input name="dieu_kien" id="dieu_kien" class="form-control mb-3" value="{{ old('dieu_kien', $ma->dieu_kien) }}">

    <label class="form-label" for="ngay_het_han">Ngày hết hạn (để trống là không hạn)</label>
    <input type="date" name="ngay_het_han" id="ngay_het_han" class="form-control mb-3" value="{{ old('ngay_het_han', $ma->ngay_het_han?->format('Y-m-d')) }}">

    <label class="d-block mb-3">
        <input type="checkbox" name="dang_hoat_dong" value="1" @checked($errors->any() ? old('dang_hoat_dong') : ($ma->dang_hoat_dong ?? true))> Đang bật
    </label>

    <button class="btn btn-warning rounded-pill">Lưu</button>
    <a href="{{ route('admin.ma-giam.index') }}" class="btn btn-link">Hủy</a>
</form>

<script>
(() => {
    const nv = document.getElementById('nv');
    const chuong = document.getElementById('chuong');
    const tatCa = [...chuong.options].slice(1);

    // Chỉ giữ lại chương của nhân vật đang chọn
    function loc() {
        const dangChon = chuong.value;
        const hop = tatCa.filter(o => o.dataset.nv === nv.value);
        chuong.replaceChildren(chuong.options[0], ...hop);
        chuong.value = hop.some(o => o.value === dangChon) ? dangChon : '';
        chuong.disabled = !nv.value;
    }

    nv.addEventListener('change', loc);
    loc();
})();
</script>
@endsection