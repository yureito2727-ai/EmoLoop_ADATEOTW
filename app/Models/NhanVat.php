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
}