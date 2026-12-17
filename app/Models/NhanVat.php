<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class NhanVat extends Model
{
    protected $table = 'nhan_vat';

    protected $fillable = ['ten', 'thu_muc', 'mo_ta', 'anh'];

    public function sanPhams()
    {
        return $this->hasMany(SanPham::class);
    }

    public function maGiams()
    {
        return $this->hasMany(MaGiam::class);
    }

    public function nguoiChoi()
    {
        return $this->belongsToMany(User::class, 'nguoi_dung_nhan_vat', 'nhan_vat_id', 'user_id')
            ->withPivot('ngay_chinh_phuc');
    }

    public function chuongs()
   {
    return $this->hasMany(Chuong::class, 'nhan_vat_id')->orderBy('thu_tu');
   }

    // 17 ô ảnh của một nhân vật, đường dẫn tương đối trong characters/{thu_muc}/
    public static function cacOAnh(): array
    {
        $ds = ['bt/bt.png'];
        foreach (['hy', 'no', 'ai', 'o'] as $chinh) {
            $ds[] = "$chinh/$chinh.png";
            foreach (array_diff(['hy', 'no', 'ai', 'o'], [$chinh]) as $phu) {
                $ds[] = "$chinh/{$chinh}_{$phu}.png";
            }
        }
        return $ds;
    }

    public function soAnhCo(): int
    {
        return collect(self::cacOAnh())
            ->filter(fn ($o) => Storage::disk('public')->exists("characters/{$this->thu_muc}/$o"))
            ->count();
    }

    // 5 nhóm ảnh để dựng giao diện: bt (1 ô) + hy/no/ai/o (mỗi nhóm 4 ô)
    public static function nhomAnh(): array
    {
        $ten = ['hy' => 'Hỷ', 'no' => 'Nộ', 'ai' => 'Ái', 'o' => 'Ố'];

        $nhom = [
            'bt' => [
                'ten' => 'Bình thường (ảnh mặc định)',
                'anh' => [['duong_dan' => 'bt/bt.png', 'nhan' => 'Ảnh mặc định']],
            ],
        ];

        foreach ($ten as $ma => $tenCx) {
            $anh = [['duong_dan' => "$ma/$ma.png", 'nhan' => "$tenCx thuần khiết"]];
            foreach ($ten as $phu => $tenPhu) {
                if ($phu !== $ma) {
                    $anh[] = ['duong_dan' => "$ma/{$ma}_{$phu}.png", 'nhan' => "$tenCx + $tenPhu"];
                }
            }
            $nhom[$ma] = ['ten' => "$tenCx chính", 'anh' => $anh];
        }

        return $nhom;
    }
}