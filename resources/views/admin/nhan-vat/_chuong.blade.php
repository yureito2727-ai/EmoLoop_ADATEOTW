@php
    $dsChuong = \App\Models\Chuong::where('nhan_vat_id', $nhanVat->id)->orderBy('thu_tu')->get();
    $thuTuCuoi = $dsChuong->max('thu_tu');
@endphp

<div class="card rounded-4 shadow-sm p-4 mb-4" id="chuong">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Chương</h5>
        <span class="badge bg-info text-dark">{{ $dsChuong->count() }} chương</span>
    </div>
    <p class="text-muted small">
        Bấm “+ Thêm chương” để thêm từng chương. File JSON có thể gắn luôn hoặc để sau.
        Muốn sửa kịch bản: tải JSON về, sửa rồi tải lên lại ở mục “Sửa” của chương.
    </p>

    @if (session('loi_json'))
        <div class="alert alert-danger py-2">
            <ul class="mb-0 ps-3">
                @foreach (session('loi_json') as $l)<li>{{ $l }}</li>@endforeach
            </ul>
        </div>
    @endif

    @if (session('canh_bao'))
        <div class="alert alert-warning py-2">
            <ul class="mb-0 ps-3">
                @foreach (session('canh_bao') as $c)<li>{{ $c }}</li>@endforeach
            </ul>
        </div>
    @endif

    @if ($errors->has('tieu_de') || $errors->has('json'))
        <div class="alert alert-danger py-2">{{ $errors->first('tieu_de') ?: $errors->first('json') }}</div>
    @endif

    @forelse ($dsChuong as $c)
        @php
            $tk = \App\Support\KiemTraNoiDungChuong::thongKe($c->noiDungMang());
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

                <div class="d-flex flex-wrap gap-2 align-items-start">
                    <a href="{{ route('admin.nhan-vat.chuong.json', [$nhanVat, $c]) }}"
                       class="btn btn-outline-dark btn-sm rounded-pill">Tải JSON</a>

                    <form method="POST" action="{{ route('admin.nhan-vat.chuong.xuat-ban', [$nhanVat, $c]) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm rounded-pill {{ $c->da_xuat_ban ? 'btn-outline-secondary' : 'btn-success' }}">
                            {{ $c->da_xuat_ban ? 'Chuyển về nháp' : 'Xuất bản' }}
                        </button>
                    </form>

                    @if ((int) $c->thu_tu === (int) $thuTuCuoi)
                        <form method="POST" action="{{ route('admin.nhan-vat.chuong.xoa', [$nhanVat, $c]) }}"
                              onsubmit="return confirm('Xóa chương {{ $c->thu_tu }}? Không hoàn tác được.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">Xóa</button>
                        </form>
                    @endif
                </div>
            </div>

            <details class="mt-2">
                <summary class="small fw-bold" style="cursor:pointer">Sửa tên / thay file JSON</summary>
                <form method="POST" action="{{ route('admin.nhan-vat.chuong.update', [$nhanVat, $c]) }}"
                      enctype="multipart/form-data" class="mt-2">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Tên chương</label>
                        <input type="text" name="tieu_de" maxlength="255" class="form-control" value="{{ $c->tieu_de }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">Thay file JSON (để trống nếu không đổi)</label>
                        <input type="file" name="json" accept=".json,application/json" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-dark btn-sm rounded-pill px-3">Lưu chương</button>
                </form>
            </details>
        </div>
    @empty
        <p class="text-muted">Nhân vật này chưa có chương nào.</p>
    @endforelse

    <details @if ($errors->has('tieu_de') || $errors->has('json') || session('loi_json')) open @endif>
        <summary class="btn btn-warning fw-bold rounded-pill px-4">+ Thêm chương</summary>
        <form method="POST" action="{{ route('admin.nhan-vat.chuong.store', $nhanVat) }}"
              enctype="multipart/form-data" class="mt-3">
            @csrf
            <div class="mb-2">
                <label class="form-label small fw-bold">Tên chương <span class="text-danger">*</span></label>
                <input type="text" name="tieu_de" maxlength="255" class="form-control" value="{{ old('tieu_de') }}" required>
                <div class="form-text">Thứ tự mở khóa tự động là chương {{ ((int) $thuTuCuoi) + 1 }}.</div>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-bold">File JSON kịch bản (không bắt buộc)</label>
                <input type="file" name="json" accept=".json,application/json" class="form-control">
                <div class="form-text">Tối đa 2 MB. Không có file thì chương được tạo ở dạng bản nháp, kịch bản trống.</div>
            </div>
            <button type="submit" class="btn btn-dark rounded-pill px-4">Thêm chương</button>
        </form>
    </details>
</div>
