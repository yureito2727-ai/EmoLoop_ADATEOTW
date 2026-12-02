<?php

namespace App\Services;

use App\Models\MaGiam;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MaGiamService
{
    /** Cấp các mã gắn với chương vừa qua. Trả về danh sách mã MỚI nhận. */
    public function capKhiQuaChuong(User $user, int $chuongId): array
    {
        $dsMa = MaGiam::where('chuong_id', $chuongId)
            ->where('dang_hoat_dong', true)
            ->where(function ($q) {
                $q->whereNull('ngay_het_han')->orWhere('ngay_het_han', '>', now());
            })
            ->get();

        $moi = [];
        foreach ($dsMa as $ma) {
            $them = DB::table('nguoi_dung_ma_giam')->insertOrIgnore([
                'user_id'    => $user->id,
                'ma_giam_id' => $ma->id,
                'da_su_dung' => false,
                'ngay_nhan'  => now(),
            ]);
            if ($them) {
                $moi[] = ['ma' => $ma->ma, 'loai_giam' => $ma->loai_giam, 'gia_tri' => $ma->gia_tri];
            }
        }
        return $moi;
    }
}