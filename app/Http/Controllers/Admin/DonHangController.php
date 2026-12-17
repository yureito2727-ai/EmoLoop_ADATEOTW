<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonHang;
use Illuminate\Http\Request;

class DonHangController extends Controller
{
    private const SAP_XEP = [
        'moi_nhat'  => ['Gần nhất', 'id', 'desc'],
        'cu_nhat'   => ['Lâu nhất', 'id', 'asc'],
        'tien_cao'  => ['Giá trị cao nhất', 'tong_tien', 'desc'],
        'tien_thap' => ['Giá trị thấp nhất', 'tong_tien', 'asc'],
    ];

    public function index(Request $request)
    {
        $data = $request->validate([
            'q' => 'nullable|string|max:100',
            'ngay' => 'nullable|date_format:Y-m-d',
        ]);

        $loc = $request->query('trang_thai');
        $q = trim($data['q'] ?? '');
        $tuKhoa = mb_substr(trim((string) $request->query('dia_chi', '')), 0, 100);
        $ngay = $data['ngay'] ?? null;
        $pt = $request->query('pt');
        $pt = in_array($pt, ['cod', 'the'], true) ? $pt : null;
        $sx = $request->query('sx');
        $sx = isset(self::SAP_XEP[$sx]) ? $sx : 'moi_nhat';
        [, $cot, $chieu] = self::SAP_XEP[$sx];

        $query = DonHang::with('user')
            ->when(isset(DonHang::TRANG_THAI[$loc]), fn ($query) => $query->where('trang_thai', $loc))
            ->when($pt, fn ($query) => $query->where('phuong_thuc_thanh_toan', $pt))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('ten_nguoi_nhan', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%"));

                // Chỉ nhập số thì tìm thêm theo ID người dùng (khớp đúng)
                if (ctype_digit($q)) {
                    $w->orWhere('user_id', (int) $q);
                }
            }));

        if ($tuKhoa !== '') {
            $cacTu = array_slice(preg_split('/\s+/u', $tuKhoa, -1, PREG_SPLIT_NO_EMPTY), 0, 6);
            foreach ($cacTu as $tu) {
                // escape % _ \ để không bị hiểu là ký tự đại diện của LIKE
                $query->where('dia_chi', 'like', '%' . addcslashes($tu, '%_\\') . '%');
            }
        }

        if ($ngay) {
            // Một ngày theo giờ Việt Nam, đổi sang múi giờ đang lưu trong database
            $dau = \Carbon\Carbon::createFromFormat('Y-m-d', $ngay, 'Asia/Ho_Chi_Minh')->startOfDay();
            $query->whereBetween('created_at', [
                $dau->copy()->setTimezone(config('app.timezone')),
                $dau->copy()->endOfDay()->setTimezone(config('app.timezone')),
            ]);
        }

        return view('admin.don-hang.index', [
            'ds' => $query->orderBy($cot, $chieu)->orderBy('id', $chieu)->paginate(15)->withQueryString(),
            'loc' => $loc,
            'q' => $q,
            'tuKhoa' => $tuKhoa,
            'ngay' => $ngay,
            'pt' => $pt,
            'sx' => $sx,
            'sapXep' => self::SAP_XEP,
        ]);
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