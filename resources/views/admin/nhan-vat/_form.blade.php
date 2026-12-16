@php($dangSua = isset($nhanVat) && $nhanVat)

<div class="mb-3">
    <label for="ten" class="form-label fw-bold">Tên nhân vật <span class="text-danger">*</span></label>
    <input type="text" id="ten" name="ten" maxlength="100"
           class="form-control @error('ten') is-invalid @enderror"
           value="{{ old('ten', $dangSua ? $nhanVat->ten : '') }}" required>
    @error('ten')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

@if ($dangSua)
    <div class="mb-3">
        <label class="form-label fw-bold">Thư mục ảnh</label>
        <input type="text" class="form-control" value="characters/{{ $nhanVat->thu_muc }}/" disabled>
        <div class="form-text">Tự sinh từ tên lúc tạo, không sửa được vì gắn với các file ảnh biểu cảm.</div>
    </div>
@endif

<div class="mb-3">
    <label for="mo_ta" class="form-label fw-bold">Mô tả</label>
    <textarea id="mo_ta" name="mo_ta" rows="4" maxlength="2000"
              class="form-control @error('mo_ta') is-invalid @enderror">{{ old('mo_ta', $dangSua ? $nhanVat->mo_ta : '') }}</textarea>
    @error('mo_ta')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="anh" class="form-label fw-bold">Ảnh đại diện</label>
    @if ($dangSua && $nhanVat->anh)
        <div class="mb-2">
            <img src="{{ asset('storage/'.$nhanVat->anh) }}?v={{ time() }}" alt="{{ $nhanVat->ten }}"
                 class="rounded-circle object-fit-cover" width="96" height="96">
        </div>
    @endif
    <input type="file" id="anh" name="anh" accept=".jpg,.jpeg,.png,.webp"
           class="form-control @error('anh') is-invalid @enderror">
    <div class="form-text">jpg, png hoặc webp, tối đa 2 MB.{{ $dangSua ? ' Để trống nếu không đổi ảnh.' : '' }}</div>
    @error('anh')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
