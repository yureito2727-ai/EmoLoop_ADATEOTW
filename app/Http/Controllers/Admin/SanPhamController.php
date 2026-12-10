<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AnhSanPham, LoaiSanPham, NhanVat, SanPham, VatPham};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SanPhamController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.san-pham.index', [
            'ds' => $this->loc($request),
            'loais' => LoaiSanPham::orderBy('id')->get(),
        ]);
    }

    public function tonKho(Request $request)
    {
        return view('admin.san-pham.ton-kho', ['ds' => $this->loc($request)]);
    }

    public function capNhatKho(Request $request, SanPham $sanPham)
    {
        $data = $request->validate(['ton_kho' => 'required|integer|min:0']);
        $sanPham->update($data);

        return back()->with('ok', 'Đã cập nhật tồn kho: ' . $sanPham->ten);
    }

    public function create()
    {
        return $this->form(new SanPham);
    }

    public function store(Request $request)
    {
        return $this->luu($request, new SanPham);
    }

    public function edit(SanPham $sanPham)
    {
        return $this->form($sanPham);
    }

    public function update(Request $request, SanPham $sanPham)
    {
        return $this->luu($request, $sanPham);
    }

    public function destroy(SanPham $sanPham)
    {
        if ($sanPham->donHangChiTiets()->exists() || $sanPham->maGiams()->exists()) {
            return back()->with('loi', 'Sản phẩm đã có đơn hàng hoặc mã giảm giá. Hãy vào Sửa và bỏ chọn "Hiển thị".');
        }

        $files = array_filter([$sanPham->anh, ...$sanPham->anhPhu->pluck('duong_dan')]);

        $sanPham->gioHangs()->delete();
        $sanPham->anhPhu()->delete();
        $sanPham->delete();
        Storage::disk('public')->delete($files);

        return back()->with('ok', 'Đã xóa sản phẩm.');
    }

    private function loc(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        return SanPham::with('loaiSanPham')
            ->when($q !== '', fn ($query) => $query->where('ten', 'like', "%{$q}%"))
            ->when($request->integer('loai'), fn ($query, $loai) => $query->where('loai_san_pham_id', $loai))
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();
    }

    private function form(SanPham $sp)
    {
        return view('admin.san-pham.form', [
            'sp' => $sp,
            'loais' => LoaiSanPham::orderBy('id')->get(),
            'nhanVats' => NhanVat::orderBy('id')->get(),
            'vatPhams' => VatPham::orderBy('id')->get(),
        ]);
    }

    private function luu(Request $request, SanPham $sp)
    {
        $data = $request->validate([
            'ten' => 'required|string|max:255',
            'loai_san_pham_id' => 'required|exists:loai_san_pham,id',
            'gia' => 'required|numeric|min:0',
            'ton_kho' => 'required|integer|min:0',
            'mo_ta' => 'nullable|string',
            'nhan_vat_id' => 'nullable|exists:nhan_vat,id',
            'vat_pham_id' => 'nullable|exists:vat_pham,id',
            'anh' => 'nullable|image|max:4096',
            'anh_phu' => 'nullable|array',
            'anh_phu.*' => 'image|max:4096',
            'xoa_anh_phu' => 'nullable|array',
        ], [], ['ten' => 'tên sản phẩm', 'gia' => 'giá', 'ton_kho' => 'tồn kho']);

        $xoa = $data['xoa_anh_phu'] ?? [];
        $moi = $request->file('anh_phu', []);
        $conLai = $sp->exists ? $sp->anhPhu()->whereNotIn('id', $xoa)->count() : 0;

        if ($conLai + count($moi) > 5) {
            return back()->withInput()->withErrors(['anh_phu' => 'Ảnh phụ tối đa 5 ảnh.']);
        }

        unset($data['anh'], $data['anh_phu'], $data['xoa_anh_phu']);
        $sp->fill($data);
        $sp->hien_thi = $request->boolean('hien_thi');

        if ($request->hasFile('anh')) {
            if ($sp->anh) {
                Storage::disk('public')->delete($sp->anh);
            }
            $sp->anh = $request->file('anh')->store('san-pham', 'public');
        }
        $sp->save();

        foreach ($sp->anhPhu()->whereIn('id', $xoa)->get() as $ap) {
            Storage::disk('public')->delete($ap->duong_dan);
            $ap->delete();
        }

        $thuTu = (int) AnhSanPham::where('san_pham_id', $sp->id)->max('thu_tu');
        foreach ($moi as $file) {
            AnhSanPham::create([
                'san_pham_id' => $sp->id,
                'duong_dan' => $file->store('san-pham', 'public'),
                'thu_tu' => ++$thuTu,
            ]);
        }

        return redirect()->route('admin.san-pham.index')->with('ok', 'Đã lưu sản phẩm.');
    }
}