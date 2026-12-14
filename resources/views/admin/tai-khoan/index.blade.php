@extends('layouts.admin')
@section('title', 'Tài khoản')
@section('content')
<h2>Tài khoản</h2>

<form method="GET" action="{{ route('admin.tai-khoan.index') }}" class="row g-2 mb-3">
    <div class="col-md-8">
        <input name="q" value="{{ $q }}" class="form-control" placeholder="Tìm theo tên, email, số điện thoại hoặc ID…" aria-label="Tìm kiếm">
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-primary">Tìm</button>
        <a href="{{ route('admin.tai-khoan.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
    </div>
</form>

<p class="text-muted">Có {{ $ds->total() }} tài khoản.</p>

<div class="table-responsive bg-white rounded-4 p-3">
    <table class="table align-middle">
        <thead>
            <tr><th>ID</th><th>Họ tên</th><th>Email</th><th>Số điện thoại</th><th>Đơn đã đặt</th><th>Mã giảm sở hữu</th><th>Vai trò</th></tr>
        </thead>
        <tbody>
        @forelse ($ds as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->so_dien_thoai ?: '—' }}</td>
                <td>{{ $u->don_hangs_count }}</td>
                <td>
                    @if ($u->laQuanTri())
                        <span class="text-muted">—</span>
                    @else
                        {{ $u->maGiams->count() }} mã
                        <button type="button" class="btn btn-link btn-sm" data-bs-toggle="modal" data-bs-target="#mg{{ $u->id }}">Xem</button>

                        <div class="modal fade" id="mg{{ $u->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Mã giảm giá của {{ $u->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                                    </div>
                                    <div class="modal-body">
                                        @forelse ($u->maGiams as $m)
                                            <div class="d-flex justify-content-between border-bottom py-2">
                                                <div>
                                                    <strong>{{ $m->ma }}</strong>
                                                    <div class="small text-muted">Nhận: {{ \Carbon\Carbon::parse($m->pivot->ngay_nhan)->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y') }}</div>
                                                </div>
                                                <span class="badge align-self-center {{ $m->pivot->da_su_dung ? 'text-bg-secondary' : 'text-bg-success' }}">
                                                    {{ $m->pivot->da_su_dung ? 'Đã dùng' : 'Chưa dùng' }}
                                                </span>
                                            </div>
                                        @empty
                                            <p class="text-muted mb-0">Người dùng này chưa nhận mã giảm giá nào.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.tai-khoan.vai-tro', $u) }}">
                        @csrf @method('PATCH')
                        <select name="vai_tro" class="form-select form-select-sm" style="min-width:150px"
                                onchange="this.form.submit()" aria-label="Vai trò {{ $u->name }}"
                                @disabled($u->id === auth()->id())>
                            <option value="user" @selected($u->vai_tro === 'user')>Người dùng</option>
                            <option value="admin" @selected($u->vai_tro === 'admin')>Quản trị viên</option>
                        </select>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">Không tìm thấy tài khoản.</td></tr>
        @endforelse
        </tbody>
    </table>
    {{ $ds->links('pagination::bootstrap-5') }}
</div>
@endsection
