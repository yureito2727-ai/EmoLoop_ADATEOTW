@extends('layouts.admin')
@section('title', 'Tồn kho')
@section('content')
<h2>Tồn kho</h2>
<form class="mb-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo tên rồi nhấn Enter"></form>
<div class="table-responsive bg-white rounded-4 p-3">
    <table class="table align-middle">
        <thead><tr><th>Sản phẩm</th><th>Tình trạng</th><th>Số lượng</th></tr></thead>
        <tbody>
        @foreach ($ds as $sp)
            <tr>
                <td>{{ $sp->ten }}</td>
                <td>
                    <span class="badge text-bg-{{ $sp->ton_kho == 0 ? 'danger' : ($sp->ton_kho < 10 ? 'warning' : 'success') }}">
                        {{ $sp->ton_kho == 0 ? 'Hết hàng' : ($sp->ton_kho < 10 ? 'Sắp hết' : 'Còn hàng') }}
                    </span>
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.ton-kho.update', $sp) }}" class="d-flex gap-2">
                        @csrf @method('PATCH')
                        <input type="number" name="ton_kho" min="0" value="{{ $sp->ton_kho }}" class="form-control" style="width:110px">
                        <button class="btn btn-sm btn-outline-primary">Lưu</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $ds->links('pagination::bootstrap-5') }}
</div>
@endsection