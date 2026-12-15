<?php

namespace Database\Seeders;

use App\Models\Chuong;
use App\Models\NhanVat;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class NhanVatSeeder extends Seeder
{
    public function run(): void
    {
        foreach (glob(database_path('data/nhan-vat/*'), GLOB_ONLYDIR) as $dir) {
            $thuMuc = basename($dir);
            $meta = $this->docJson("$dir/nhan-vat.json");

            $nv = NhanVat::updateOrCreate(
                ['thu_muc' => $thuMuc],
                ['ten' => $meta['ten'], 'mo_ta' => $meta['mo_ta'] ?? null]
            );

            foreach (glob("$dir/chuong-*.json") as $file) {
                if (!preg_match('/chuong-(\d+)\.json$/', $file, $m)) {
                    continue;
                }

                $data = $this->docJson($file);

                Chuong::updateOrCreate(
                    ['nhan_vat_id' => $nv->id, 'thu_tu' => (int) $m[1]],
                    [
                        'tieu_de'     => $data['tieu_de'],
                        'da_xuat_ban' => $data['da_xuat_ban'] ?? false,
                        'noi_dung'    => Arr::except($data, ['tieu_de', 'da_xuat_ban']),
                    ]
                );
            }
        }
    }

    private function docJson(string $file): array
    {
        return json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
    }
}
