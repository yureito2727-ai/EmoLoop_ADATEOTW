# Báo cáo tiến độ – EmoLoop

> Cập nhật: 2026-12-19 · Nguồn: git log, routes/web.php, app/Models, app/Http/Controllers, resources/views, public/js, public/css, database/migrations, Emo_loop.sql

---

## 1. Đã xong

### Môi trường
- Laravel 13 (PHP 8.3), Vite, Tailwind CSS, Bootstrap 5; CSS riêng: `account.css`, `app.css`, `game.css`, `san-pham.css`, `shop.css`, `thanh-toan.css`
- Commit khởi tạo: `cfdd0ad` (30/09/2026)

### Database / Migrations
- **14 bảng** tổng cộng: `users` (migration gốc Laravel) + 13 bảng nghiệp vụ trong `Emo_loop.sql`: `loai_san_pham`, `nhan_vat`, `chuong`, `vat_pham`, `san_pham`, `ma_giam`, `gio_hang`, `don_hang`, `don_hang_chi_tiet`, `tien_trinh`, `nguoi_dung_ma_giam`, `nguoi_dung_vat_pham`, `nguoi_dung_nhan_vat`
- Migration `2026_10_28`: thêm `hien_thi` (san_pham), `dieu_kien` (ma_giam)
- Migration `2026_10_28`: thêm `avatar` vào `users`
- Migration `2026_10_29`: tạo bảng `anh_san_pham`
- Migration `2026_11_01`: tạo bảng `dia_chi`
- Migration `2026_11_06`: file rỗng (xem mục 4)
- **13 models** trong `app/Models`: `User`, `SanPham`, `LoaiSanPham`, `NhanVat`, `Chuong`, `VatPham`, `MaGiam`, `GioHang`, `DonHang`, `DonHangChiTiet`, `TienTrinh`, `DiaChi`, `AnhSanPham` — quan hệ Eloquent đầy đủ

### Auth
- Đăng ký (thêm `so_dien_thoai`, Việt hoá), đăng nhập, quên mật khẩu, đặt lại, xác minh email, xác nhận mật khẩu — commit `669d01b`
- Quên mật khẩu & đặt lại mật khẩu: bỏ `middleware('guest')` khỏi 4 route `password.*` để dùng được khi đang đăng nhập, chuyển hướng về `tai-khoan.ho-so` (kèm `ok_password`) nếu đang đăng nhập, đồng bộ giao diện `auth/forgot-password` và `auth/reset-password` theo `layouts.auth`, thêm link "Quên mật khẩu?" (`target="_blank"`) trong modal thêm tài khoản (`_chuyen-tai-khoan.blade.php`) và bổ sung `Lang/vi/passwords.php` (19/12/2026)
- Chuyển tài khoản nhanh: `ChuyenTaiKhoanController` + `GhiNhoTaiKhoanDangNhap` listener — commit `71c2494`
- Cập nhật hồ sơ: tên, số điện thoại, địa chỉ, đổi mật khẩu
- **Avatar có crop trong trình duyệt**: kéo-thả, zoom, canvas 512×512 (`account-modal.blade.php`, `ho-so.blade.php`)

### Màn hình chính
- `home.blade.php` có đầy đủ hai nút **Play** (`route('game.nhan-vat')`) và **Xem shop** (`/shop`), nền ảnh toàn màn hình
- Header (`layouts/app.blade.php`) dùng logo **Emo Loop** và icon Shop/Giỏ hàng, trong suốt ở trang chủ, nền tối ở các trang khác; **Giới thiệu** chuyển xuống footer

### Shop
- Danh sách (`/shop`), lọc loại/tìm kiếm/voucher/sắp xếp, chi tiết (`/san-pham/{id}`)
- Thư viện ảnh phụ tối đa 6 ảnh (`AnhSanPham`, attribute `thuVienAnh`)
- Dòng voucher tự động trên thẻ sản phẩm (`getDongVoucherAttribute`)
- Khối **"Có thể bạn cũng thích"**: 4 sản phẩm ngẫu nhiên cùng hiển thị, còn hàng (`shop/show.blade.php` + `ProductController::show`)
- Nút **Sửa sản phẩm** hiển thị cho admin (`$laAdmin = auth()->user()->laQuanTri()`): `shop/index.blade.php`, `PATCH /san-pham/{id}` kiểm tra `laQuanTri()` bên trong controller, **không có middleware admin ở route**
- Đã làm lại giao diện trang danh sách sản phẩm (`shop/index.blade.php`, `public/css/shop.css`, `SanPham::getNhanGiamAttribute`) (18/12/2026)

### Giỏ hàng & Thanh toán
- CRUD giỏ hàng đầy đủ, JSON API — commit `69e2c68`
- Trang thanh toán: chọn dòng, COD hoặc thẻ (4 số cuối), phí ship cố định 30.000đ / giảm 15.000đ (hardcode)
- DB transaction có `lockForUpdate`, trừ tồn kho, đánh dấu mã đã dùng
- Trang xác nhận đơn thành công; huỷ đơn trả tồn kho và hoàn mã

### Tài khoản người dùng
- Hồ sơ, danh sách đơn hàng + chi tiết, mã giảm giá, đổi mật khẩu — commit `71c2494`
- Xác nhận đăng xuất (modal)

### Game
- Chọn nhân vật → danh sách chương (khoá/mở theo tiến trình) — commit `041f783`, `4c2ff16`, `266df0b`
- `GameEngineController.vaoChuong`: trả JSON (điểm khởi đầu, ảnh, nội dung JSON), lưu `tien_trinh`
- Logic chọn ảnh theo điểm: `App\Support\ChonAnh` (PHP) + mirror trong `emo-engine.js`
- Hàm **`doiNen()`** đã có trong `emo-engine.js` (dòng 86): đổi ảnh nền theo `noi_dung.nen`, `cot_moc.nen`, `lua_chon.nen`
- JS engine (`emo-engine.js`): render thoại, lựa chọn, biểu đồ điểm, thanh tiến trình, màn tổng kết

---

## 2. Đang làm

- **Màn tổng kết game**: đã có trong `hienTongKet()` (dòng 248):
  - (a) Biểu đồ cột 4 cảm xúc: **có** — dựng `tk-col`/`tk-bar` dòng 260–283
  - (b) Thông báo Đạt/Chưa đạt dựa trên `dieu_kien` trong `noi_dung`: **có** — đọc `st.dieuKien` (dòng 363), so sánh tại dòng 249, hiển thị "Đạt"/"Chưa đạt" + class `pass`/`fail` (dòng 307–312)
  - Nút "Chương tiếp theo" hiện là placeholder (`bao('Chương tiếp theo sẽ nối ở bước 5.')`); chưa có API ghi phần thưởng (bước 7)

---

## 3. Đối chiếu 8 bước LUONG_LAM_VIEC

> Lưu ý: file `LUONG_LAM_VIEC` không tìm thấy trong repo. Danh sách 8 bước dưới đây lấy theo yêu cầu của bạn.

| # | Bước | Trạng thái | Bằng chứng |
|---|------|------------|------------|
| 1 | Model + dữ liệu mẫu | ✅ Xong | 13 models, `Emo_loop.sql`, commit `10a45e2` |
| 2 | Breeze (auth) | ✅ Xong | `app/Http/Controllers/Auth/`, commit `669d01b` |
| 3 | Màn hình chính | ✅ Xong | `home.blade.php` có nút Play và Xem shop; `layouts/app.blade.php` nav logo/icon + trong suốt ở trang chủ |
| 4 | Shop | ✅ Xong | `ProductController`, `shop/index.blade.php`, `shop/show.blade.php`, commit `663ab43` |
| 5 | Giỏ hàng + đặt hàng | ✅ Xong | `GioHangController`, `ThanhToanController`, commit `69e2c68` |
| 6 | Engine game | ✅ Xong (cơ bản) | `GameController`, `GameEngineController`, `emo-engine.js`, commit `041f783`–`266df0b` |
| 7 | Điểm nối game và shop (cấp mã giảm giá / vật phẩm khi kết thúc chương hoặc chinh phục nhân vật) | ❌ Chưa làm | Không có route POST nào ghi vào `nguoi_dung_vat_pham`, `nguoi_dung_nhan_vat`, `nguoi_dung_ma_giam`; nút "Chương tiếp theo" là placeholder trong JS |
| 8 | Trang quản trị | ❌ Chưa làm | Thư mục `Admin/` chưa có; nhóm route `quan-tri` bị comment |

---

## 4. Tài liệu và code không khớp

| Vấn đề | Chi tiết |
|--------|----------|
| Migration phí vận chuyển rỗng | `2026_11_06_144630_them_phi_van_chuyen_vao_don_hang.php` body `up()` và `down()` hoàn toàn rỗng; phí ship hardcode trong `ThanhToanController` (`PHI_VAN_CHUYEN = 30_000`, `GIAM_VAN_CHUYEN = 15_000`) |
| `Emo_loop.sql` lỗi thời | Thiếu bảng `anh_san_pham`, `dia_chi`; thiếu cột `hien_thi` (san_pham), `dieu_kien` (ma_giam), `avatar` (users). Migrations là nguồn chính; SQL chỉ dùng để dựng DB mới |
| Nhóm route `quan-tri` bị comment | `routes/web.php` cuối file; thư mục `app/Http/Controllers/Admin/` chưa tồn tại |
| Route tài khoản thiếu middleware | `Route::get('/tai-khoan/don-hang', ...)`, route `ChuyenTaiKhoan` ở cuối `web.php` không được bọc trong nhóm `middleware('auth')` |
| `PATCH /san-pham/{id}` không có middleware admin ở route | Kiểm tra `laQuanTri()` chỉ ở trong body controller (`abort_unless`), không phải middleware route; bảo vệ đúng nhưng dễ bị bỏ sót khi refactor |
| `User::tienTrinh()` khai báo `hasOne` | Bảng `tien_trinh` có unique key `(user_id, nhan_vat_id)` — một user có nhiều dòng (mỗi nhân vật một tiến trình); quan hệ nên là `hasMany` |

---

## 5. Việc tiếp theo (tối đa 5 mục)

1. **Làm bước 7 – điểm nối game và shop**: thêm API endpoint (POST) ghi vào `nguoi_dung_vat_pham`, `nguoi_dung_nhan_vat`, `nguoi_dung_ma_giam` khi người chơi đạt điều kiện kết thúc chương hoặc chinh phục nhân vật; nối nút "Chương tiếp theo" trong `emo-engine.js` vào endpoint này (câu placeholder hiện ghi "nối ở bước 5", cần đổi thành bước 7 khi làm)
3. **Sửa middleware auth** — bọc các route đơn hàng và chuyển tài khoản cuối file `web.php` vào nhóm `middleware('auth')` đúng cách
4. **Làm trang quản trị** — tạo thư mục `Admin/`, viết `SanPhamController` và `LoaiSanPhamController`, bật lại nhóm route `quan-tri` (kèm middleware `admin`)
5. **Đồng bộ `Emo_loop.sql`** — thêm `anh_san_pham`, `dia_chi`, các cột mới vào file SQL. Lưu ý: file hiện có `DROP TABLE` nên **không chạy được trên DB đang có dữ liệu**; migrations là nguồn chính, SQL chỉ để dựng DB mới từ đầu
