<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chuong extends Model
{
    protected $table = 'chuong';

    protected $fillable = ['nhan_vat_id', 'tieu_de', 'thu_tu', 'noi_dung', 'da_xuat_ban'];

    protected $casts = [
        'noi_dung' => 'array',
        'da_xuat_ban' => 'boolean',
    ];

    public function vatPhams()
    {
        return $this->hasMany(VatPham::class);
    }

    public function tienTrinhs()
    {
        return $this->hasMany(TienTrinh::class);
    }

    public function nhanVat()
    {
        return $this->belongsTo(NhanVat::class, 'nhan_vat_id');
    }

    public function noiDungMang(): array
    {
        $nd = $this->noi_dung;
        if (is_string($nd)) {
            $nd = json_decode($nd, true);
        }
        return is_array($nd) ? $nd : [];
    }
}