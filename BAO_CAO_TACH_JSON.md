# BÁO CÁO TÁCH JSON CHƯƠNG GAME – Emo Loop

## 12.1 Hiện trạng trước khi làm (bước 0)

| Câu hỏi | Trả lời |
|---|---|
| EngelSeeder tạo những gì | Chỉ tạo 1 bản ghi `NhanVat` (`thu_muc = engel`) và 2 bản ghi `Chuong` (`thu_tu = 1`, `thu_tu = 2`). Không tạo `vat_pham`, `ma_giam` hay `san_pham` (phần đó nằm riêng ở `SanPhamSeeder.php`). |
| Số chương, thu_tu, tieu_de, da_xuat_ban | 2 chương: `thu_tu = 1` (*"Vòng lặp đầu tiên"*, `da_xuat_ban = true`) và `thu_tu = 2` (*"Ngày giống hệt hôm qua"*, `da_xuat_ban = true`). |
| `nhan_vat.ten` và `thu_muc` trong DB | `ten = "Shirako Prisma"`, `thu_muc = "engel"` (`mo_ta = "nhân vật"`, `anh = ""`). Không có dòng trùng. |
| Seeder dùng create hay updateOrCreate | `EngelSeeder` dùng `updateOrCreate` cho cả `NhanVat` và `Chuong`. |
| Nhân vật phụ (Lux...) xuất hiện thế nào | Không có nhân vật phụ (như Lux) xuất hiện trong JSON của các chương; bảng `nhan_vat` chỉ có 1 dòng duy nhất (`id = 1`). |
| `git status` ban đầu có file chưa commit không | Không (`nothing to commit, working tree clean`; nhánh `main` đang đi trước `origin/main` 1 commit `fd23f09`). |

## 12.2 Dấu vân tay trước và sau

| nhan_vat_id | thu_tu | tieu_de | hash trước | hash sau | Giống nhau |
|---|---|---|---|---|---|
| 1 | 1 | Vòng lặp đầu tiên | `6fa7bcbbe05c5490e288228f54a7758d` | `6fa7bcbbe05c5490e288228f54a7758d` | Có |
| 1 | 2 | Ngày giống hệt hôm qua | `6fa7bcbbe05c5490e288228f54a7758d` | `6fa7bcbbe05c5490e288228f54a7758d` | Có |

Số dòng `nhan_vat` trước/sau: `1` / `1`  
Số dòng `chuong` trước/sau: `2` / `2`

## 12.3 File đã tạo / sửa

| File | Tạo mới hay sửa | Ghi chú |
|---|---|---|
| `storage/app/backup-chuong-truoc-khi-tach.sql` | Tạo mới | File sao lưu bảng `chuong` và `nhan_vat` bằng `mysqldump` trước khi chạy seeder (không commit vào git). |
| `database/data/nhan-vat/engel/nhan-vat.json` | Tạo mới | Metadata nhân vật xuất từ DB (`ten`: `"Shirako Prisma"`, `mo_ta`: `"nhân vật"`). |
| `database/data/nhan-vat/engel/chuong-1.json` | Tạo mới | Nội dung chương 1 xuất từ DB. |
| `database/data/nhan-vat/engel/chuong-2.json` | Tạo mới | Nội dung chương 2 xuất từ DB. |
| `database/data/nhan-vat/README.md` | Tạo mới | Tài liệu hướng dẫn cấu trúc thư mục, cách thêm nhân vật mới và cảnh báo vận hành. |
| `database/seeders/NhanVatSeeder.php` | Tạo mới | Seeder dùng chung đọc mọi thư mục trong `database/data/nhan-vat/*`. |
| `app/Models/Chuong.php` | Sửa | Chỉ thêm `'nhan_vat_id'` vào `$fillable` để `Chuong::updateOrCreate` hoạt động với chương mới. |
| `database/seeders/EngelSeeder.php` | Xóa | Đã xóa sau khi kiểm chứng và được người dùng đồng ý ở bước 6. |
| `database/seeders/DatabaseSeeder.php` | Sửa | Bổ sung `$this->call([NhanVatSeeder::class, SanPhamSeeder::class]);`. |
| `BAO_CAO_TACH_JSON.md` | Tạo mới | File báo cáo kết quả thực hiện. |

Xác nhận đã **không** thay toàn bộ file dùng chung nào ở mục 2: ☒ Có ☐ Không

## 12.4 Kết quả kiểm chứng

| Kiểm tra | Kết quả |
|---|---|
| Chạy seeder lần 1 | Đạt (`php artisan db:seed --class=NhanVatSeeder` thành công, 24 ms). |
| Chạy seeder lần 2, không trùng dòng | Đạt (`nhan_vat`: 1 dòng, `chuong`: 2 dòng, hash không đổi). |
| JSON sai cú pháp báo lỗi đúng | Đạt (test với bản tạm `_test_broken/nhan-vat.json` thiếu dấu phẩy, ném `JsonException: Syntax error` tại `NhanVatSeeder.php:44`; đã xóa bản tạm ngay sau đó). |
| Chơi thử chương 1 | Chưa làm (chưa mở trình duyệt chơi thử `/game`; mới xác minh dữ liệu DB khớp hash 100%). |
| Chơi thử chương 2 | Chưa làm (chưa mở trình duyệt chơi thử `/game`; mới xác minh dữ liệu DB khớp hash 100%). |
| Ảnh nhân vật và ảnh nền hiển thị đúng | Chưa làm (chưa mở trình duyệt kiểm tra hiển thị giao diện). |

## 12.5 Việc đã hỏi người dùng và quyết định

| Câu hỏi | Người dùng trả lời |
|---|---|
| Xóa phần cũ trong EngelSeeder? | Đồng ý xóa hẳn `EngelSeeder.php`, cập nhật `DatabaseSeeder.php`, và tiếp tục hoàn tất các bước còn lại. |

## 12.6 Commit

- Hash commit: `464a847` (`Tách JSON chương game ra database/data, thêm NhanVatSeeder dùng chung`)
- Đã push: ☒ Có ☐ Chưa (`6781b8b..464a847  main -> main`)

## 12.7 Vấn đề phát sinh và việc còn lại

- Trong quá trình chạy trên môi trường Laragon: `php` và `mysqldump` không nằm trong `PATH` mặc định nên đã gọi trực tiếp binary trong `C:\laragon\bin\`.
- Việc còn lại: bạn có thể vào `/game` trên trình duyệt để chơi thử chương 1, chương 2 và kiểm tra hiển thị ảnh nhân vật/ảnh nền thực tế. File báo cáo `BAO_CAO_TACH_JSON.md` vừa tạo ở thư mục gốc chưa được commit (nếu muốn lưu lên git, bạn có thể commit thêm file này).

## 12.8 Cách thêm nhân vật mới (xác nhận README đã có)

☒ Đã tạo `database/data/nhan-vat/README.md`
