<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class KiemTraNoiDungChuong
{
    public const CAM_XUC = ['hy', 'no', 'ai', 'o'];

    // JSON khung cho chương chưa có kịch bản
    public static function khung(): array
    {
        return [
            'diem_khoi_dau' => ['hy' => 0, 'no' => 0, 'ai' => 0, 'o' => 0],
            'dieu_kien'     => (object) [],
            'giai_doan'     => [],
        ];
    }

    // Đọc file JSON upload. Trả về [mảng|null, mảng lỗi]
    public static function docFile(UploadedFile $file): array
    {
        $text = file_get_contents($file->getRealPath());
        // Bỏ BOM UTF-8 (trình soạn văn bản trên Windows hay thêm vào, làm json_decode lỗi)
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);

        try {
            $nd = json_decode($text, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            return [null, ['File JSON sai cú pháp: ' . $e->getMessage()]];
        }

        return [$nd, []];
    }

    // Trả về ['loi' => [...], 'canh_bao' => [...]]
    public static function kiemTra($nd): array
    {
        $loi = [];
        $canhBao = [];

        if (!is_array($nd) || $nd === [] || array_is_list($nd)) {
            return [
                'loi' => ['Nội dung gốc phải là một đối tượng JSON { ... } có các khóa diem_khoi_dau, dieu_kien, giai_doan.'],
                'canh_bao' => [],
            ];
        }

        // diem_khoi_dau
        $dkd = $nd['diem_khoi_dau'] ?? null;
        if (!is_array($dkd)) {
            $loi[] = 'Thiếu "diem_khoi_dau" (đối tượng có 4 khóa hy, no, ai, o).';
        } else {
            foreach (self::CAM_XUC as $k) {
                if (!isset($dkd[$k]) || !is_int($dkd[$k]) || $dkd[$k] < 0) {
                    $loi[] = "\"diem_khoi_dau.$k\" phải là số nguyên từ 0 trở lên.";
                }
            }
        }

        // dieu_kien
        if (!array_key_exists('dieu_kien', $nd) || !is_array($nd['dieu_kien'])) {
            $loi[] = 'Thiếu "dieu_kien" (đối tượng, có thể để {} khi chưa quyết định điều kiện qua chương).';
        } elseif ($nd['dieu_kien'] === []) {
            $canhBao[] = '"dieu_kien" đang trống: chưa có điều kiện qua chương.';
        }

        // nen ở gốc
        self::kiemNen($canhBao, $nd['nen'] ?? null, 'ở gốc');

        // giai_doan
        $gd = $nd['giai_doan'] ?? null;
        if (!is_array($gd) || ($gd !== [] && !array_is_list($gd))) {
            $loi[] = '"giai_doan" phải là một danh sách [ ... ].';
        } else {
            if ($gd === []) {
                $canhBao[] = 'Chưa có giai đoạn nào (kịch bản trống).';
            }

            $idDaCo = [];
            $coLon = false;

            foreach ($gd as $i => $g) {
                $viTriGd = 'giai_doan #' . ($i + 1);

                if (!is_array($g) || !isset($g['cot_moc']) || !is_array($g['cot_moc'])) {
                    $loi[] = "$viTriGd: thiếu danh sách \"cot_moc\".";
                    continue;
                }

                foreach ($g['cot_moc'] as $j => $cm) {
                    $viTri = "$viTriGd, cột mốc #" . ($j + 1);

                    if (!is_array($cm)) {
                        $loi[] = "$viTri: phải là một đối tượng.";
                        continue;
                    }

                    // id
                    if (!isset($cm['id']) || !is_string($cm['id']) || $cm['id'] === '') {
                        $loi[] = "$viTri: thiếu \"id\" (chuỗi, ví dụ \"g1-nho1\").";
                    } elseif (isset($idDaCo[$cm['id']])) {
                        $loi[] = "$viTri: id \"{$cm['id']}\" bị trùng trong chương.";
                    } else {
                        $idDaCo[$cm['id']] = true;
                    }

                    // loai
                    if (!isset($cm['loai']) || !in_array($cm['loai'], ['nho', 'lon'], true)) {
                        $loi[] = "$viTri: \"loai\" phải là \"nho\" hoặc \"lon\".";
                    } elseif ($cm['loai'] === 'lon') {
                        $coLon = true;
                    }

                    self::kiemNen($canhBao, $cm['nen'] ?? null, $viTri);

                    // thoai -> lua_chon -> diem, nen
                    if (isset($cm['thoai']) && is_array($cm['thoai'])) {
                        foreach ($cm['thoai'] as $t => $thoai) {
                            if (!is_array($thoai) || !isset($thoai['lua_chon']) || !is_array($thoai['lua_chon'])) {
                                continue;
                            }
                            foreach ($thoai['lua_chon'] as $l => $lc) {
                                $viTriLc = "$viTri, thoại #" . ($t + 1) . ", lựa chọn #" . ($l + 1);
                                if (!is_array($lc)) {
                                    $loi[] = "$viTriLc: phải là một đối tượng.";
                                    continue;
                                }
                                if (isset($lc['diem'])) {
                                    if (!is_array($lc['diem'])) {
                                        $loi[] = "$viTriLc: \"diem\" phải là đối tượng như {\"hy\": 2}.";
                                    } else {
                                        foreach ($lc['diem'] as $key => $v) {
                                            if (!in_array($key, self::CAM_XUC, true) || !is_int($v)) {
                                                $loi[] = "$viTriLc: \"diem\" chỉ nhận khóa hy, no, ai, o và giá trị là số nguyên (âm được).";
                                                break;
                                            }
                                        }
                                    }
                                }
                                self::kiemNen($canhBao, $lc['nen'] ?? null, $viTriLc);
                            }
                        }
                    }
                }
            }

            if ($gd !== [] && !$coLon) {
                $canhBao[] = 'Chưa có cột mốc lớn nào ("loai": "lon"), ảnh nhân vật sẽ không đổi trong chương này.';
            }
        }

        return [
            'loi'      => array_slice($loi, 0, 20),   // tránh bức tường lỗi
            'canh_bao' => array_slice(array_values(array_unique($canhBao)), 0, 20),
        ];
    }

    // Số giai đoạn và cột mốc, dùng để hiện thống kê
    public static function thongKe($nd): array
    {
        $gd = (is_array($nd) && is_array($nd['giai_doan'] ?? null)) ? $nd['giai_doan'] : [];
        $cm = 0;
        foreach ($gd as $g) {
            if (is_array($g) && is_array($g['cot_moc'] ?? null)) {
                $cm += count($g['cot_moc']);
            }
        }
        return ['giai_doan' => count($gd), 'cot_moc' => $cm];
    }

    private static function kiemNen(array &$canhBao, $nen, string $viTri): void
    {
        if ($nen === null) {
            return;
        }
        if (!is_string($nen) || !Storage::disk('public')->exists($nen)) {
            $canhBao[] = "Ảnh nền " . (is_string($nen) ? "\"$nen\"" : '') . " ($viTri) chưa có file trong storage/app/public, game sẽ giữ nền cũ.";
        }
    }
}
