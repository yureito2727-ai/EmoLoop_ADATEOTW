<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoaiSanPham;
use App\Models\SanPham;
use Illuminate\Http\Request;

class LoaiSanPhamController extends Controller
{
    public function index()
    {
        $danhMuc = LoaiSanPham::orderBy('id')->get();
        $soLuong = SanPham::selectRaw('loai_san_pham_id, COUNT(*) as tong')
            ->groupBy('loai_san_pham_id')
            ->pluck('tong', 'loai_san_pham_id');

        return view('admin.danh-muc.index', compact('danhMuc', 'soLuong'));
    }

    public function create()
    {
        return view('admin.danh-muc.form', ['loaiSanPham' => new LoaiSanPham]);
    }

    public function store(Request $request)
    {
        return $this->luu($request, new LoaiSanPham, 'Đã thêm danh mục.');
    }

    public function edit(LoaiSanPham $loaiSanPham)
    {
        return view('admin.danh-muc.form', compact('loaiSanPham'));
    }

    public function update(Request $request, LoaiSanPham $loaiSanPham)
    {
        return $this->luu($request, $loaiSanPham, 'Đã cập nhật danh mục.');
    }

    public function destroy(LoaiSanPham $loaiSanPham)
    {
        if (SanPham::where('loai_san_pham_id', $loaiSanPham->id)->exists()) {
            return back()->with('loi', 'Danh mục còn sản phẩm nên chưa xóa được.');
        }

        $loaiSanPham->delete();

        return back()->with('ok', 'Đã xóa danh mục.');
    }

    private function luu(Request $request, LoaiSanPham $loai, string $thongBao)
    {
        $duLieu = $request->validate(
            ['ten' => 'required|string|max:100', 'mo_ta' => 'nullable|string'],
            ['ten.required' => 'Vui lòng nhập tên danh mục.', 'ten.max' => 'Tên tối đa 100 ký tự.']
        );

        $loai->ten = $duLieu['ten'];
        $loai->mo_ta = $duLieu['mo_ta'] ?? null;
        $loai->save();

        return redirect()->route('admin.danh-muc.index')->with('ok', $thongBao);
    }
}