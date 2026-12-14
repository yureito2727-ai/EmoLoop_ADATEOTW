<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonHang;
use Illuminate\Support\Facades\DB;

class ThongKeController extends Controller
{
    // Trạng thái không tính vào doanh thu. KIỂM TRA lại khóa trong DonHang::TRANG_THAI
    private const KHONG_TINH = ['da_huy'];

    public function index()
    {
        $hopLe = DonHang::whereNotIn('trang_thai', self::KHONG_TINH);

        $doanhThu = (clone $hopLe)->sum('tong_tien');
        $soDon = (clone $hopLe)->count();
        $soSanPham = DB::table('don_hang_chi_tiet as ct')
            ->join('don_hang as d', 'd.id', '=', 'ct.don_hang_id')
            ->whereNotIn('d.trang_thai', self::KHONG_TINH)
            ->sum('ct.so_luong');

        // Doanh thu 12 tháng gần nhất, tính theo giờ Việt Nam
        $tu = now('Asia/Ho_Chi_Minh')->startOfMonth()->subMonths(11);
        $theoThang = [];
        for ($i = 0; $i < 12; $i++) {
            $theoThang[$tu->copy()->addMonths($i)->format('Y-m')] = 0;
        }

        $don = DonHang::whereNotIn('trang_thai', self::KHONG_TINH)
            ->where('created_at', '>=', $tu->copy()->setTimezone(config('app.timezone')))
            ->get(['tong_tien', 'created_at']);

        foreach ($don as $d) {
            $k = $d->created_at->timezone('Asia/Ho_Chi_Minh')->format('Y-m');
            if (isset($theoThang[$k])) {
                $theoThang[$k] += $d->tong_tien;
            }
        }

        return view('admin.thong-ke.index', compact('doanhThu', 'soDon', 'soSanPham', 'theoThang'));
    }
}
