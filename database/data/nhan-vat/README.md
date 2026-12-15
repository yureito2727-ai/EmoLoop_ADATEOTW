# Dữ liệu nhân vật & chương game (`database/data/nhan-vat`)

## 1. Cấu trúc thư mục & quy ước đặt tên

```text
database/data/nhan-vat/
└── {thu_muc}/             <- trùng giá trị cột nhan_vat.thu_muc
    ├── nhan-vat.json      <- thông tin nhân vật (ten, mo_ta)
    ├── chuong-1.json      <- chương có thu_tu = 1
    └── chuong-2.json      <- chương có thu_tu = 2
```

- Tên thư mục phải trùng `nhan_vat.thu_muc` (và trùng thư mục ảnh `storage/app/public/characters/{thu_muc}/`).
- Số `N` trong `chuong-N.json` chính là `thu_tu` của chương (không cần ghi `thu_tu` bên trong file JSON).
- Tên file không dấu, chữ thường, nối bằng `-`.

## 2. Cách thêm nhân vật mới

1. Tạo thư mục `database/data/nhan-vat/{thu_muc}/`.
2. Tạo `nhan-vat.json` với `ten` và `mo_ta`.
3. Tạo các file `chuong-1.json`, `chuong-2.json`, ... (chỉ đặt `"da_xuat_ban": true` khi đã chuẩn bị đủ ảnh).
4. Đặt đủ **16 ảnh** biểu cảm (cộng ảnh `"bình thường"` nếu đã áp dụng) vào `storage/app/public/characters/{thu_muc}/`.
5. Chạy seeder:

```bash
php artisan db:seed --class=NhanVatSeeder
```

## 3. Cảnh báo vận hành

- `NhanVatSeeder` dùng `updateOrCreate` và **ghi đè** cột `noi_dung` (cùng `tieu_de`, `da_xuat_ban`) từ file JSON vào DB.
- Khi trang quản trị đã cho phép sửa kịch bản trực tiếp trên DB, **không chạy lại** `NhanVatSeeder` trên DB đang vận hành để tránh mất dữ liệu đã chỉnh sửa; chỉ dùng để dựng DB mới hoặc nạp nhân vật/chương mới.
