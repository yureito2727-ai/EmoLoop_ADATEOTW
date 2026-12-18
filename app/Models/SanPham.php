<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanPham extends Model
{
    protected $table = 'san_pham';

    protected $fillable = [
        'loai_san_pham_id', 'ten', 'mo_ta', 'gia', 'ton_kho',
        'hien_thi', 'anh', 'nhan_vat_id', 'vat_pham_id',
    ];

    protected $casts = [
        'hien_thi' => 'boolean',
    ];

    public function loaiSanPham()
    {
        return $this->belongsTo(LoaiSanPham::class);
    }

    public function nhanVat()
    {
        return $this->belongsTo(NhanVat::class);
    }

    public function vatPham()
    {
        return $this->belongsTo(VatPham::class);
    }

    public function maGiams()
    {
        return $this->hasMany(MaGiam::class);
    }

    // Các mã giảm giá còn hiệu lực của sản phẩm này
    public function maGiamHieuLuc()
    {
        return $this->hasMany(MaGiam::class)->conHieuLuc();
    }

    public function gioHangs()
    {
        return $this->hasMany(GioHang::class);
    }

    public function donHangChiTiets()
    {
        return $this->hasMany(DonHangChiTiet::class);
    }

    // Chỉ lấy sản phẩm đang hiển thị
    public function scopeHienThi($query)
    {
        return $query->where('hien_thi', true);
    }

    // Dòng voucher hiện trên thẻ sản phẩm (rỗng nếu chưa có)
    public function getDongVoucherAttribute(): string
    {
        return $this->maGiamHieuLuc->first()?->mo_ta ?? '';
    }

    // Nhãn giảm giá ngắn gọn ở góc ảnh sản phẩm (ví dụ -15% hoặc -20.000đ)
    public function getNhanGiamAttribute(): ?string
    {
        $m = $this->maGiamHieuLuc->first();
        if (! $m) {
            return null;
        }

        if (in_array($m->loai_giam, ['phan_tram', '%'], true)) {
            $val = (float) $m->gia_tri;
            $num = $val == (int) $val ? (int) $val : $val;

            return '-' . $num . '%';
        }

        return '-' . number_format((float) $m->gia_tri, 0, ',', '.') . 'đ';
    }

    public function anhPhu()
{
    return $this->hasMany(AnhSanPham::class)->orderBy('thu_tu');
}

// Đường dẫn ảnh cho thư viện: ảnh chính trước, rồi ảnh phụ, tối đa 6
public function getThuVienAnhAttribute(): array
{
    return collect([$this->anh])
        ->merge($this->anhPhu->pluck('duong_dan'))
        ->filter()
        ->take(6)
        ->values()
        ->all();
}
    // Số tiền giảm trên 1 sản phẩm của một mã (cùng công thức với ThanhToanController)
    private function tienGiamCuaMa(MaGiam $m): float
    {
        $gia = (float) $this->gia;

        return in_array($m->loai_giam, ['phan_tram', '%'], true)
            ? round($gia * (float) $m->gia_tri / 100)
            : min($gia, (float) $m->gia_tri);
    }

    // Thông tin giảm giá hiển thị ở trang chi tiết, tùy người đang xem
    public function giamGiaCho(?User $user): array
    {
        $dsMa = $this->maGiamHieuLuc;
        $gia = (float) $this->gia;

        $daNhan = $user
            ? \Illuminate\Support\Facades\DB::table('nguoi_dung_ma_giam')
                ->where('user_id', $user->id)
                ->whereIn('ma_giam_id', $dsMa->pluck('id'))
                ->get()
                ->keyBy('ma_giam_id')
            : collect();

        $tot = null;
        $giamMax = 0;
        $goiY = [];

        foreach ($dsMa as $m) {
            $dong = $daNhan->get($m->id);

            if ($dong && ! $dong->da_su_dung) {
                $g = $this->tienGiamCuaMa($m);
                if ($g > $giamMax) {
                    $giamMax = $g;
                    $tot = $m;
                }
            } elseif (! $dong && $m->chuong_id) {
                $chuong = Chuong::find($m->chuong_id);
                if ($chuong) {
                    $goiY[] = 'Qua chương ' . $chuong->thu_tu . ' để nhận mã ' . $m->ma
                        . ' (giảm ' . $this->nhanGiam($m) . ')';
                }
            }
        }

        return [
            'ma'      => $tot?->ma,
            'nhan'    => $tot ? '-' . $this->nhanGiam($tot) : null,
            'gia_sau' => $gia - $giamMax,
            'goi_y'   => $goiY,
        ];
    }

    private function nhanGiam(MaGiam $m): string
    {
        return in_array($m->loai_giam, ['phan_tram', '%'], true)
            ? (float) $m->gia_tri . '%'
            : number_format((float) $m->gia_tri, 0, ',', '.') . 'đ';
    }
}