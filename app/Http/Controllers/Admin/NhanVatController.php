<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chuong;
use App\Models\MaGiam;
use App\Models\NhanVat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NhanVatController extends Controller
{
    public function index()
    {
        $dsNhanVat = NhanVat::withCount('chuongs')->orderBy('id')->get();

        return view('admin.nhan-vat.index', compact('dsNhanVat'));
    }

    public function show(NhanVat $nhanVat)
    {
        $dsChuong = Chuong::where('nhan_vat_id', $nhanVat->id)->orderBy('thu_tu')->get();

        // Gom mã giảm giá theo chương bằng MỘT truy vấn (tránh N+1)
        $maGiamTheoChuong = MaGiam::with('sanPham')
            ->whereIn('chuong_id', $dsChuong->pluck('id'))
            ->get()
            ->groupBy('chuong_id');

        return view('admin.nhan-vat.show', compact('nhanVat', 'dsChuong', 'maGiamTheoChuong'));
    }

    public function create()
    {
        return view('admin.nhan-vat.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->luat(), [], $this->tenTruong());

        $thuMuc = $this->taoThuMuc($data['ten']);

        $nhanVat = NhanVat::create([
            'ten'     => $data['ten'],
            'mo_ta'   => $data['mo_ta'] ?? null,
            'thu_muc' => $thuMuc,
        ]);

        // Tạo sẵn 5 thư mục ảnh biểu cảm
        foreach (['bt', 'hy', 'no', 'ai', 'o'] as $loai) {
            Storage::disk('public')->makeDirectory("characters/{$thuMuc}/{$loai}");
        }

        if ($request->hasFile('anh')) {
            $nhanVat->update(['anh' => $this->luuAnhDaiDien($request, $thuMuc)]);
        }

        return redirect()
            ->route('admin.nhan-vat.edit', $nhanVat)
            ->with('ok', 'Đã tạo nhân vật. Bước tiếp theo: thêm ảnh biểu cảm và chương.');
    }

    public function edit(NhanVat $nhanVat)
    {
        return view('admin.nhan-vat.edit', compact('nhanVat'));
    }

    public function update(Request $request, NhanVat $nhanVat)
    {
        $data = $request->validate($this->luat(), [], $this->tenTruong());

        $nhanVat->ten   = $data['ten'];
        $nhanVat->mo_ta = $data['mo_ta'] ?? null;   // thu_muc KHÔNG được sửa

        if ($request->hasFile('anh')) {
            $anhCu = $nhanVat->anh;
            $nhanVat->anh = $this->luuAnhDaiDien($request, $nhanVat->thu_muc);

            // Đuôi file mới khác đuôi cũ thì xóa ảnh cũ cho khỏi rác
            if ($anhCu && $anhCu !== $nhanVat->anh) {
                Storage::disk('public')->delete($anhCu);
            }
        }

        $nhanVat->save();

        return redirect()
            ->route('admin.nhan-vat.edit', $nhanVat)
            ->with('ok', 'Đã lưu thông tin nhân vật.');
    }

    private function luat(): array
    {
        return [
            'ten'   => ['required', 'string', 'max:100'],
            'mo_ta' => ['nullable', 'string', 'max:2000'],
            'anh'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function tenTruong(): array
    {
        return ['ten' => 'tên nhân vật', 'mo_ta' => 'mô tả', 'anh' => 'ảnh đại diện'];
    }

    // "Engel Nguyễn" -> "engel-nguyen"; trùng thì thêm -2, -3...
    private function taoThuMuc(string $ten): string
    {
        $goc = Str::slug($ten) ?: 'nhan-vat';
        $thuMuc = $goc;
        $i = 2;
        while (NhanVat::where('thu_muc', $thuMuc)->exists()) {
            $thuMuc = $goc . '-' . $i++;
        }
        return $thuMuc;
    }

    private function luuAnhDaiDien(Request $request, string $thuMuc): string
    {
        $duoi = strtolower($request->file('anh')->getClientOriginalExtension());
        return $request->file('anh')->storeAs("characters/{$thuMuc}", "avatar.{$duoi}", 'public');
    }

    public function taiAnh(Request $request, NhanVat $nhanVat)
    {
        $request->validate([
            // Chỉ chấp nhận đúng 17 đường dẫn chuẩn, chặn mọi đường dẫn tự bịa
            'o_anh' => ['required', Rule::in(NhanVat::cacOAnh())],
            'anh'   => ['required', 'image', 'mimes:png', 'max:4096'],
        ], [], ['o_anh' => 'ô ảnh', 'anh' => 'ảnh']);

        $o = $request->input('o_anh');

        Storage::disk('public')->putFileAs(
            "characters/{$nhanVat->thu_muc}/" . dirname($o),
            $request->file('anh'),
            basename($o)
        );

        return redirect(route('admin.nhan-vat.edit', $nhanVat) . '#anh-bieu-cam')
            ->with('ok', "Đã lưu ảnh {$o}.");
    }

    public function xoaAnh(Request $request, NhanVat $nhanVat)
    {
        $request->validate([
            'o_anh' => ['required', Rule::in(NhanVat::cacOAnh())],
        ]);

        $o = $request->input('o_anh');
        Storage::disk('public')->delete("characters/{$nhanVat->thu_muc}/{$o}");

        return redirect(route('admin.nhan-vat.edit', $nhanVat) . '#anh-bieu-cam')
            ->with('ok', "Đã xóa ảnh {$o}.");
    }
}
