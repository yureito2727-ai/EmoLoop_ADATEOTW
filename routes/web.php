<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GioHangController;
use App\Http\Controllers\GameEngineController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\Admin\SanPhamController;
use App\Http\Controllers\Admin\LoaiSanPhamController;
use App\Http\Controllers\Admin\NhanVatController;
use App\Http\Controllers\Admin\ChuongController;
use App\Http\Controllers\TaiKhoanController;
use App\Http\Controllers\ThanhToanController;
use App\Http\Controllers\TaiKhoanDonHangController;
use App\Http\Controllers\ChuyenTaiKhoanController;

Route::get('/', function () {
    return view('home');
});

Route::get('/shop', [ProductController::class, 'index'])->name('shop');

Route::get('/san-pham/{sanPham}', [ProductController::class, 'show'])->name('san-pham.show');

Route::middleware('auth')->group(function () {
    Route::get('/tai-khoan', [TaiKhoanController::class, 'hoSo'])->name('tai-khoan.ho-so');
    Route::get('/tai-khoan/ma-giam', [TaiKhoanController::class, 'maGiam'])->name('tai-khoan.ma-giam');
    Route::get('/tai-khoan/mat-khau', [TaiKhoanController::class, 'matKhau'])->name('tai-khoan.mat-khau.form');
    Route::patch('/tai-khoan', [ProfileController::class, 'update'])->name('tai-khoan.update');
    Route::put('/tai-khoan/mat-khau', [ProfileController::class, 'updatePassword'])->name('tai-khoan.mat-khau');
    Route::put('/tai-khoan/dia-chi', [ProfileController::class, 'updateAddress'])->name('tai-khoan.dia-chi');
});

require __DIR__.'/auth.php';
Route::get('/auth/google/redirect', [\App\Http\Controllers\Auth\GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [\App\Http\Controllers\Auth\GoogleController::class, 'callback'])->name('google.callback');

Route::middleware('auth')->group(function () {
    Route::get('/gio-hang', [GioHangController::class, 'index'])->name('gio-hang.index');
    Route::post('/gio-hang', [GioHangController::class, 'store'])->name('gio-hang.store');
    Route::patch('/gio-hang/{gioHang}', [GioHangController::class, 'update'])->name('gio-hang.update');
    Route::delete('/gio-hang/{gioHang}', [GioHangController::class, 'destroy'])->name('gio-hang.destroy');
    Route::delete('/gio-hang', [GioHangController::class, 'clear'])->name('gio-hang.clear');
});

Route::middleware('auth')->patch('/san-pham/{sanPham}', [ProductController::class, 'update'])->name('san-pham.update');
Route::middleware('auth')->post('/game/chuong/{chuong}/vao', [GameEngineController::class, 'vaoChuong'])
    ->name('game.vao');
Route::middleware('auth')->get('/game/chuong/{chuong}', [GameEngineController::class, 'trangChoi'])
    ->name('game.choi');
Route::middleware('auth')->get('/game', [GameController::class, 'chonNhanVat'])->name('game.nhan-vat');
Route::middleware('auth')->get('/game/nhan-vat/{nhanVat}', [GameController::class, 'danhSachChuong'])->name('game.chuong-ds');


Route::middleware('auth')->group(function () {
    Route::get('/thanh-toan', [ThanhToanController::class, 'index'])->name('thanh-toan.index');
    Route::post('/thanh-toan', [ThanhToanController::class, 'store'])->name('thanh-toan.store');
    Route::get('/thanh-toan/xong/{donHang}', [ThanhToanController::class, 'xong'])->name('thanh-toan.xong');
});

Route::middleware(['auth', 'admin'])->prefix('quan-tri')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.danh-muc.index'))->name('home');
    Route::resource('danh-muc', LoaiSanPhamController::class)->except('show')->parameters(['danh-muc' => 'loaiSanPham']);
    Route::resource('san-pham', SanPhamController::class)->except('show')->parameters(['san-pham' => 'sanPham']);
    Route::get('ton-kho', [SanPhamController::class, 'tonKho'])->name('ton-kho');
    Route::patch('ton-kho/{sanPham}', [SanPhamController::class, 'capNhatKho'])->name('ton-kho.update');
    Route::get('don-hang', [\App\Http\Controllers\Admin\DonHangController::class, 'index'])->name('don-hang.index');
    Route::get('don-hang/{donHang}', [\App\Http\Controllers\Admin\DonHangController::class, 'show'])->name('don-hang.show');
    Route::patch('don-hang/{donHang}/tiep', [\App\Http\Controllers\Admin\DonHangController::class, 'tiep'])->name('don-hang.tiep');
    Route::patch('don-hang/{donHang}/huy', [\App\Http\Controllers\Admin\DonHangController::class, 'huy'])->name('don-hang.huy');
    Route::resource('ma-giam', \App\Http\Controllers\Admin\MaGiamController::class)->except('show')->parameters(['ma-giam' => 'maGiam']);
    Route::patch('ma-giam/{maGiam}/bat-tat', [\App\Http\Controllers\Admin\MaGiamController::class, 'batTat'])->name('ma-giam.bat-tat');
    Route::get('tai-khoan', [\App\Http\Controllers\Admin\TaiKhoanController::class, 'index'])->name('tai-khoan.index');
    Route::patch('tai-khoan/{user}/vai-tro', [\App\Http\Controllers\Admin\TaiKhoanController::class, 'doiVaiTro'])->name('tai-khoan.vai-tro');
    Route::get('thong-ke', [\App\Http\Controllers\Admin\ThongKeController::class, 'index'])->name('thong-ke');
    Route::get('/nhan-vat', [NhanVatController::class, 'index'])->name('nhan-vat.index');
    Route::get('/nhan-vat/tao', [NhanVatController::class, 'create'])->name('nhan-vat.create');
    Route::post('/nhan-vat', [NhanVatController::class, 'store'])->name('nhan-vat.store');
    Route::get('/nhan-vat/{nhanVat}', [NhanVatController::class, 'show'])->name('nhan-vat.show');
    Route::get('/nhan-vat/{nhanVat}/sua', [NhanVatController::class, 'edit'])->name('nhan-vat.edit');
    Route::put('/nhan-vat/{nhanVat}', [NhanVatController::class, 'update'])->name('nhan-vat.update');
    Route::post('/nhan-vat/{nhanVat}/anh', [NhanVatController::class, 'taiAnh'])->name('nhan-vat.anh.tai');
    Route::delete('/nhan-vat/{nhanVat}/anh', [NhanVatController::class, 'xoaAnh'])->name('nhan-vat.anh.xoa');
    Route::post('/nhan-vat/{nhanVat}/chuong', [ChuongController::class, 'store'])->name('nhan-vat.chuong.store');
    Route::put('/nhan-vat/{nhanVat}/chuong/{chuong}', [ChuongController::class, 'update'])->name('nhan-vat.chuong.update');
    Route::patch('/nhan-vat/{nhanVat}/chuong/{chuong}/xuat-ban', [ChuongController::class, 'doiTrangThai'])->name('nhan-vat.chuong.xuat-ban');
    Route::get('/nhan-vat/{nhanVat}/chuong/{chuong}/json', [ChuongController::class, 'taiJson'])->name('nhan-vat.chuong.json');
    Route::delete('/nhan-vat/{nhanVat}/chuong/{chuong}', [ChuongController::class, 'destroy'])->name('nhan-vat.chuong.xoa');
});
   
Route::middleware('auth')->group(function () {
    Route::get('/tai-khoan/don-hang', [TaiKhoanDonHangController::class, 'index'])->name('tai-khoan.don-hang');
    Route::get('/tai-khoan/don-hang/{donHang}', [TaiKhoanDonHangController::class, 'show'])->name('tai-khoan.don-hang.show');
    Route::post('/tai-khoan/don-hang/{donHang}/huy', [TaiKhoanDonHangController::class, 'huy'])->name('tai-khoan.don-hang.huy');

    Route::post('/tai-khoan/chuyen/{user}', [ChuyenTaiKhoanController::class, 'chuyen'])->name('tai-khoan.chuyen');
    Route::post('/tai-khoan/them-tai-khoan', [ChuyenTaiKhoanController::class, 'them'])->name('tai-khoan.them-tk');
    Route::post('/tai-khoan/go-tai-khoan/{user}', [ChuyenTaiKhoanController::class, 'go'])->name('tai-khoan.go-tk');

    Route::post('/game/chuong/{chuong}/hoan-thanh', [GameEngineController::class, 'hoanThanhChuong'])->name('game.hoan-thanh');
});