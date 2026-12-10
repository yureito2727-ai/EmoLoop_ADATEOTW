<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Chuong, MaGiam, NhanVat, SanPham};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MaGiamController extends Controller
{
    public function index()
    {
        return view('admin.ma-giam.index', [
            'ds' => MaGiam::with('sanPham')->orderBy('id')->get(),
            'chuongs' => Chuong::all()->keyBy('id'),
        ]);
    }

    public function create() { return $this->form(new MaGiam); }
    public function edit(MaGiam $maGiam) { return $this->form($maGiam); }
    public function store(Request $request) { return $this->luu($request, new MaGiam); }
    public function update(Request $request, MaGiam $maGiam) { return $this->luu($request, $maGiam); }

    public function batTat(MaGiam $maGiam)
    {
        $maGiam->update(['dang_hoat_dong' => ! $maGiam->dang_hoat_dong]);

        return back()->with('ok', ($maGiam->dang_hoat_dong ? 'Đã bật mã ' : 'Đã tắt mã ') . $maGiam->ma);
    }

    public function destroy(MaGiam $maGiam)
    {
        $daDung = $maGiam->donHangs()->exists()
            || DB::table('nguoi_dung_ma_giam')->where('ma_giam_id', $maGiam->id)->exists();

        if ($daDung) {
            return back()->with('loi', 'Mã đã có người nhận nên không xóa được, bạn hãy tắt mã.');
        }

        $maGiam->delete();

        return back()->with('ok', 'Đã xóa mã.');
    }

    private function form(MaGiam $ma)
    {
        return view('admin.ma-giam.form', [
            'ma' => $ma,
            'nhanVats' => NhanVat::orderBy('id')->get(),
            'sanPhams' => SanPham::orderBy('ten')->get(),
            'chuongs' => Chuong::orderBy('nhan_vat_id')->orderBy('thu_tu')->get(),
        ]);
    }

    private function luu(Request $request, MaGiam $ma)
    {
        $data = $request->validate([
            'ma' => ['required', 'alpha_dash', 'max:50', Rule::unique('ma_giam', 'ma')->ignore($ma->id)],
            'loai_giam' => ['required', 'in:%,tien'],
            'gia_tri' => ['required', 'numeric', 'min:1', $request->input('loai_giam') === '%' ? 'max:100' : 'max:100000000'],
            'ngay_het_han' => ['nullable', 'date'],
            'san_pham_id' => ['required', 'exists:san_pham,id'],
            // Chương phải thuộc đúng nhân vật đã chọn
            'chuong_id' => ['nullable', 'required_with:nhan_vat_loc', Rule::exists('chuong', 'id')
                ->where(fn ($q) => $request->filled('nhan_vat_loc')
                    ? $q->where('nhan_vat_id', $request->input('nhan_vat_loc'))
                    : $q)],
            'dieu_kien' => ['nullable', 'string', 'max:255'],
        ], [
            'chuong_id.required_with' => 'Bạn đã chọn nhân vật, hãy chọn thêm chương.',
        ], [
            'ma' => 'mã', 'gia_tri' => 'giá trị', 'san_pham_id' => 'sản phẩm', 'chuong_id' => 'chương',
        ]);

        $chuong = ! empty($data['chuong_id']) ? Chuong::find($data['chuong_id']) : null;

        $data['ma'] = strtoupper($data['ma']);
        $data['ngay_het_han'] = ! empty($data['ngay_het_han'])
            ? Carbon::parse($data['ngay_het_han'])->endOfDay()
            : null;

        // Để trống hoặc đang là câu tự điền thì tạo lại theo chương mới chọn
        $dieuKien = $data['dieu_kien'] ?? '';
        if ($dieuKien === '' || preg_match('/^Qua chương \d+( của .+)?$/u', $dieuKien)) {
            $dieuKien = $chuong
                ? 'Qua chương ' . $chuong->thu_tu . ' của ' . NhanVat::find($chuong->nhan_vat_id)?->ten
                : null;
        }
        $data['dieu_kien'] = $dieuKien;

        $ma->fill($data);
        $ma->chuong_id = $chuong?->id;
        $ma->dang_hoat_dong = $request->boolean('dang_hoat_dong');
        $ma->save();

        return redirect()->route('admin.ma-giam.index')->with('ok', 'Đã lưu mã giảm giá.');
    }
}