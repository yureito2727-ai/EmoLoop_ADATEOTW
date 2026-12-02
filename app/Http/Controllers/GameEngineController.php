<?php

namespace App\Http\Controllers;

use App\Models\Chuong;
use App\Models\TienTrinh;
use App\Support\ChonAnh;
use Illuminate\Http\Request;
use App\Services\MaGiamService;

class GameEngineController extends Controller
{
    public function vaoChuong(Request $request, Chuong $chuong)
    {
        $user = $request->user();

        abort_unless($chuong->da_xuat_ban, 404);

        $tt = TienTrinh::where('user_id', $user->id)
            ->where('nhan_vat_id', $chuong->nhan_vat_id)
            ->first();

        // Chương xa nhất đã mở; chưa có tiến trình thì chỉ mở chương 1
        $thuTuDaMo = $tt ? $tt->chuong->thu_tu : 1;
        abort_if($chuong->thu_tu > $thuTuDaMo, 403, 'Chương này đang bị khóa.');

        $noiDung = $chuong->noi_dung;
        $diem = array_merge(
            ['hy' => 0, 'no' => 0, 'ai' => 0, 'o' => 0],
            $noiDung['diem_khoi_dau'] ?? []
        );
        $diem = array_map(fn ($v) => max(0, (int) $v), $diem);

        $nguong = ChonAnh::nguong($noiDung);
        $anh = ChonAnh::chon($diem, $chuong->nhanVat->thu_muc, $nguong);
        $cotMocDau = $noiDung['giai_doan'][0]['cot_moc'][0]['id'] ?? '';

        if (! $tt) {
            $tt = new TienTrinh([
                'user_id'     => $user->id,
                'nhan_vat_id' => $chuong->nhan_vat_id,
                'chuong_id'   => $chuong->id,
            ]);
        }
        // Chơi lại chương cũ: KHÔNG hạ chuong_id (chương xa nhất đã mở)

        $tt->fill([
            'diem_hy'      => $diem['hy'],
            'diem_no'      => $diem['no'],
            'diem_ai'      => $diem['ai'],
            'diem_o'       => $diem['o'],
            'giai_doan'    => 1,
            'cot_moc'      => $cotMocDau,
            'anh_hien_tai' => $anh,
        ])->save();

        return response()->json([
            'chuong' => [
                'id'      => $chuong->id,
                'tieu_de' => $chuong->tieu_de,
                'thu_tu'  => $chuong->thu_tu,
            ],
            'thu_muc'  => $chuong->nhanVat->thu_muc,
            'diem'     => $diem,
            'anh'      => $anh,
            'nguong'   => $nguong,
            'noi_dung' => $noiDung,
        ]);
    }
        public function hoanThanhChuong(Request $request, Chuong $chuong, MaGiamService $maGiam)
    {
        abort_unless($chuong->da_xuat_ban, 404);
        $user = $request->user();

        $tt = TienTrinh::where('user_id', $user->id)
            ->where('nhan_vat_id', $chuong->nhan_vat_id)
            ->first();

        // Phải đã vào chương này (chương không bị khóa)
        abort_unless($tt, 403);
        abort_if($chuong->thu_tu > $tt->chuong->thu_tu, 403, 'Chương này đang bị khóa.');

        $data = $request->validate([
            'diem'    => 'required|array',
            'diem.hy' => 'required|integer|min:0|max:1000',
            'diem.no' => 'required|integer|min:0|max:1000',
            'diem.ai' => 'required|integer|min:0|max:1000',
            'diem.o'  => 'required|integer|min:0|max:1000',
        ]);
        $diem = $data['diem'];

        $dat = $this->datDieuKien($diem, $chuong->noi_dung['dieu_kien'] ?? []);

        $maMoi = [];
        $chuongKeId = null;

        if ($dat) {
            $maMoi = $maGiam->capKhiQuaChuong($user, $chuong->id);

            $ke = Chuong::where('nhan_vat_id', $chuong->nhan_vat_id)
                ->where('da_xuat_ban', true)
                ->where('thu_tu', '>', $chuong->thu_tu)
                ->orderBy('thu_tu')
                ->first();

            // Mở chương kế khi vừa qua chương xa nhất đã mở
            if ($ke && $chuong->thu_tu == $tt->chuong->thu_tu) {
                $tt->chuong_id = $ke->id;
                $tt->save();
            }
            $chuongKeId = $ke?->id;
        }

        return response()->json([
            'dat'        => $dat,
            'ma_moi'     => $maMoi,
            'chuong_ke'  => $chuongKeId,
        ]);
    }

    /** dieu_kien dạng {"hy": 15}: mỗi cảm xúc phải đạt từ mức đó trở lên. */
    private function datDieuKien(array $diem, array $dieuKien): bool
    {
        foreach ($dieuKien as $cx => $toiThieu) {
            if (($diem[$cx] ?? 0) < $toiThieu) {
                return false;
            }
        }
        return true;
    }

    public function trangChoi(Chuong $chuong)
{
    abort_unless($chuong->da_xuat_ban, 404);

    return view('game.chuong', compact('chuong'));
}
}