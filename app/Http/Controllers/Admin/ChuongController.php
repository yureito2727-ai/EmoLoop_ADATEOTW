<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chuong;
use App\Models\MaGiam;
use App\Models\NhanVat;
use App\Models\TienTrinh;
use App\Models\VatPham;
use App\Support\KiemTraNoiDungChuong as KiemTra;
use Illuminate\Http\Request;

class ChuongController extends Controller
{
    public function store(Request $request, NhanVat $nhanVat)
    {
        $request->validate($this->luat(), [], $this->tenTruong());

        $nd = KiemTra::khung();
        $canhBao = [];

        if ($request->hasFile('json')) {
            [$nd, $loi] = KiemTra::docFile($request->file('json'));
            if (!$loi) {
                $kq = KiemTra::kiemTra($nd);
                $loi = $kq['loi'];
                $canhBao = $kq['canh_bao'];
            }
            if ($loi) {
                return $this->baoLoi($nhanVat, $loi)->withInput();
            }
        }

        // KHÔNG dùng $nhanVat->chuongs()->max(): quan hệ có orderBy, dễ lỗi ONLY_FULL_GROUP_BY
        $thuTu = (int) Chuong::where('nhan_vat_id', $nhanVat->id)->max('thu_tu') + 1;

        $chuong = Chuong::create([
            'nhan_vat_id' => $nhanVat->id,
            'tieu_de'     => $request->input('tieu_de'),
            'thu_tu'      => $thuTu,
            'noi_dung'    => $nd,
            'da_xuat_ban' => false,
        ]);

        return $this->quayVe($nhanVat, "Đã thêm chương {$chuong->thu_tu}: {$chuong->tieu_de} (bản nháp).", $canhBao);
    }

    public function update(Request $request, NhanVat $nhanVat, Chuong $chuong)
    {
        $this->thuocVe($nhanVat, $chuong);
        $request->validate($this->luat(), [], $this->tenTruong());

        $canhBao = [];
        $chuong->tieu_de = $request->input('tieu_de');

        if ($request->hasFile('json')) {
            [$nd, $loi] = KiemTra::docFile($request->file('json'));
            if (!$loi) {
                $kq = KiemTra::kiemTra($nd);
                $loi = $kq['loi'];
                $canhBao = $kq['canh_bao'];
            }
            if ($loi) {
                return $this->baoLoi($nhanVat, $loi);   // lỗi thì không lưu gì (kể cả tên)
            }

            $chuong->noi_dung = $nd;

            // Chương đang xuất bản mà JSON mới không có giai đoạn -> về nháp
            if ($chuong->da_xuat_ban && KiemTra::thongKe($nd)['giai_doan'] === 0) {
                $chuong->da_xuat_ban = false;
                $canhBao[] = 'Kịch bản mới chưa có giai đoạn nào nên chương đã được chuyển về bản nháp.';
            }
        }

        $chuong->save();

        return $this->quayVe($nhanVat, "Đã lưu chương {$chuong->thu_tu}.", $canhBao);
    }

    public function doiTrangThai(NhanVat $nhanVat, Chuong $chuong)
    {
        $this->thuocVe($nhanVat, $chuong);

        if ($chuong->da_xuat_ban) {
            $chuong->da_xuat_ban = false;
            $chuong->save();
            return $this->quayVe($nhanVat, "Đã chuyển chương {$chuong->thu_tu} về bản nháp.");
        }

        $nd = $chuong->noiDungMang();
        $kq = KiemTra::kiemTra($nd);
        $loi = $kq['loi'];
        if (!$loi && KiemTra::thongKe($nd)['giai_doan'] === 0) {
            $loi[] = 'Chương chưa có giai đoạn nào (kịch bản trống), hãy tải JSON lên trước.';
        }
        if ($loi) {
            return $this->baoLoi($nhanVat, array_merge(['Chưa thể xuất bản chương ' . $chuong->thu_tu . ':'], $loi));
        }

        $chuong->da_xuat_ban = true;
        $chuong->save();

        $canhBao = $kq['canh_bao'];
        $soAnh = $nhanVat->soAnhCo();
        if ($soAnh < 17) {
            $canhBao[] = "Nhân vật mới có $soAnh/17 ảnh, cột mốc lớn có thể thiếu ảnh khi chơi.";
        }

        return $this->quayVe($nhanVat, "Đã xuất bản chương {$chuong->thu_tu}.", $canhBao);
    }

    public function taiJson(NhanVat $nhanVat, Chuong $chuong)
    {
        $this->thuocVe($nhanVat, $chuong);

        $json = json_encode(
            $chuong->noiDungMang(),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        return response($json, 200, [
            'Content-Type'        => 'application/json; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="chuong-' . $chuong->thu_tu . '.json"',
        ]);
    }

    public function destroy(NhanVat $nhanVat, Chuong $chuong)
    {
        $this->thuocVe($nhanVat, $chuong);

        $cuoi = (int) Chuong::where('nhan_vat_id', $nhanVat->id)->max('thu_tu');
        $loi = [];

        if ((int) $chuong->thu_tu !== $cuoi) {
            $loi[] = 'Chỉ xóa được chương cuối cùng, để thứ tự mở khóa không bị hở.';
        }
        if (TienTrinh::where('chuong_id', $chuong->id)->exists()) {
            $loi[] = 'Đã có người chơi mở tới chương này. Hãy chuyển về bản nháp thay vì xóa.';
        }
        if (VatPham::where('chuong_id', $chuong->id)->exists()) {
            $loi[] = 'Chương này đang có vật phẩm gắn vào.';
        }
        if (MaGiam::where('chuong_id', $chuong->id)->exists()) {
            $loi[] = 'Chương này đang có mã giảm giá gắn vào.';
        }

        if ($loi) {
            return $this->baoLoi($nhanVat, array_merge(["Không xóa được chương {$chuong->thu_tu}:"], $loi));
        }

        $so = $chuong->thu_tu;
        $chuong->delete();

        return $this->quayVe($nhanVat, "Đã xóa chương $so.");
    }

    // ---------- hàm phụ ----------

    private function luat(): array
    {
        return [
            'tieu_de' => ['required', 'string', 'max:255'],
            'json'    => ['nullable', 'file', 'extensions:json', 'max:2048'],
        ];
    }

    private function tenTruong(): array
    {
        return ['tieu_de' => 'tên chương', 'json' => 'file JSON'];
    }

    // Chặn truy cập chương của nhân vật khác bằng cách đổi id trên URL
    private function thuocVe(NhanVat $nhanVat, Chuong $chuong): void
    {
        abort_unless((int) $chuong->nhan_vat_id === (int) $nhanVat->id, 404);
    }

    private function quayVe(NhanVat $nhanVat, string $ok, array $canhBao = [])
    {
        return redirect(route('admin.nhan-vat.edit', $nhanVat) . '#chuong')
            ->with('ok', $ok)
            ->with('canh_bao', $canhBao);
    }

    private function baoLoi(NhanVat $nhanVat, array $loi)
    {
        return redirect(route('admin.nhan-vat.edit', $nhanVat) . '#chuong')
            ->with('loi_json', $loi);
    }
}
