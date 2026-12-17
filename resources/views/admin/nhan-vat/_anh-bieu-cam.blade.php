@php
    $dia = \Illuminate\Support\Facades\Storage::disk('public');
    $soAnh = $nhanVat->soAnhCo();
@endphp

<style>
    .o-anh { border: 2px dashed #d9c9d6; border-radius: 16px; padding: 10px; text-align: center; height: 100%; }
    .o-anh.co { border-style: solid; border-color: #c8f0d2; }
    .o-anh-khung { aspect-ratio: 1 / 1; background: #f4eef3; border-radius: 12px; display: grid; place-items: center; overflow: hidden; margin-bottom: 8px; }
    .o-anh-khung img { width: 100%; height: 100%; object-fit: contain; }
    .o-anh-ten { font-weight: 700; font-size: 13px; }
    .o-anh-file { font-size: 11px; color: #6f5a75; margin-bottom: 8px; word-break: break-all; }
</style>

<div class="card rounded-4 shadow-sm p-4 mb-4" id="anh-bieu-cam">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Ảnh biểu cảm</h5>
        <span class="badge {{ $soAnh === 17 ? 'bg-success' : 'bg-warning text-dark' }}">Đã có {{ $soAnh }}/17</span>
    </div>
    <p class="text-muted small">
        Chỉ nhận file PNG, tối đa 4 MB. Chọn file là tải lên ngay và thay ảnh cũ trong ô đó.
        Tên file do hệ thống tự đặt, không cần đổi tên.
    </p>

    @if ($errors->has('anh') || $errors->has('o_anh'))
        <div class="alert alert-danger py-2">{{ $errors->first('anh') ?: $errors->first('o_anh') }}</div>
    @endif

    @foreach (\App\Models\NhanVat::nhomAnh() as $ma => $nhom)
        <h6 class="mt-4 mb-2">
            {{ $nhom['ten'] }}
            <small class="text-muted fw-normal">characters/{{ $nhanVat->thu_muc }}/{{ $ma }}/</small>
        </h6>
        <div class="row g-3">
            @foreach ($nhom['anh'] as $o)
                @php
                    $duongDan = "characters/{$nhanVat->thu_muc}/{$o['duong_dan']}";
                    $co = $dia->exists($duongDan);
                @endphp
                <div class="col-6 col-md-3">
                    <div class="o-anh {{ $co ? 'co' : '' }}">
                        <div class="o-anh-khung">
                            @if ($co)
                                <img src="{{ asset('storage/'.$duongDan) }}?v={{ $dia->lastModified($duongDan) }}" alt="{{ $o['nhan'] }}">
                            @else
                                <span class="text-muted small">Chưa có</span>
                            @endif
                        </div>
                        <div class="o-anh-ten">{{ $o['nhan'] }}</div>
                        <div class="o-anh-file">{{ basename($o['duong_dan']) }}</div>

                        <form method="POST" action="{{ route('admin.nhan-vat.anh.tai', $nhanVat) }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="o_anh" value="{{ $o['duong_dan'] }}">
                            <label class="btn btn-sm btn-outline-dark rounded-pill w-100 mb-1">
                                {{ $co ? 'Thay ảnh' : 'Tải lên' }}
                                <input type="file" name="anh" accept="image/png" hidden onchange="this.form.submit()">
                            </label>
                        </form>

                        @if ($co)
                            <form method="POST" action="{{ route('admin.nhan-vat.anh.xoa', $nhanVat) }}"
                                  onsubmit="return confirm('Xóa ảnh {{ $o['duong_dan'] }}?')">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="o_anh" value="{{ $o['duong_dan'] }}">
                                <button type="submit" class="btn btn-link btn-sm text-danger p-0">Xóa</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
