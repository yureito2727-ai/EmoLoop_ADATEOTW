<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonHang;
use Illuminate\Http\Request;

class DonHangController extends Controller
{
    public function index(Request $request)
    {
        $loc = $request->query('trang_thai');

        $ds = DonHang::with('user')
            ->when(isset(DonHang::TRANG_THAI[$loc]), fn ($q) => $q->where('trang_thai', $loc))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.don-hang.index', compact('ds', 'loc'));
    }

    public function show(DonHang $donHang)
    {
        $donHang->load('chiTiets.sanPham', 'user');
        $buoc = DonHang::BUOC_THEO_DOI;
        $i = array_search($donHang->trang_thai, $buoc, true);
        $tiep = $i === false ? null : ($buoc[$i + 1] ?? null);

        return view('admin.don-hang.show', compact('donHang', 'tiep'));
    }

    public function tiep(DonHang $donHang)
    {
        $buoc = DonHang::BUOC_THEO_DOI;
        $i = array_search($donHang->trang_thai, $buoc, true);

        // Chỉ đổi nếu trạng thái vẫn như lúc đọc (tránh đè lên đơn khách vừa hủy)
        $ok = $i !== false && isset($buoc[$i + 1]) && DonHang::whereKey($donHang->id)
            ->where('trang_thai', $buoc[$i])
            ->update(['trang_thai' => $buoc[$i + 1]]);

        return back()->with($ok ? 'ok' : 'loi', $ok ? 'Đã cập nhật trạng thái.' : 'Không cập nhật được.');
    }

    public function huy(DonHang $donHang)
    {
        $ok = $donHang->huy(['cho_xac_nhan', 'dang_chuan_bi']);

        return back()->with($ok ? 'ok' : 'loi', $ok ? 'Đã hủy đơn.' : 'Đơn này không hủy được nữa.');
    }
}