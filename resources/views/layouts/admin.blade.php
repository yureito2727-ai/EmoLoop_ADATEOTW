<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Quản trị') – Emo Loop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff7ec; }
        .ad-head { background: linear-gradient(90deg, #ff6ec7, #ffb38a 55%, #ffd95a); }
    </style>
</head>
<body>
    <header class="ad-head d-flex justify-content-between align-items-center px-4 py-3">
        <strong class="fs-4">Emo Loop · Quản trị</strong>
        <div class="d-flex gap-2">
            <a href="{{ url('/shop') }}" class="btn btn-light rounded-pill">Về shop</a>
            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button class="btn btn-outline-dark rounded-pill">Đăng xuất</button>
            </form>
        </div>
    </header>

    <div class="container-fluid p-4">
        <div class="row g-4">
            <nav class="col-md-2 nav nav-pills flex-column align-self-start">
                <a class="nav-link {{ request()->routeIs('admin.danh-muc.*') ? 'active' : '' }}"
                   href="{{ route('admin.danh-muc.index') }}">Danh mục</a>
                    <a class="nav-link {{ request()->routeIs('admin.san-pham.*') ? 'active' : '' }}" href="{{ route('admin.san-pham.index') }}">Sản phẩm</a>
                     <a class="nav-link {{ request()->routeIs('admin.ton-kho*') ? 'active' : '' }}" href="{{ route('admin.ton-kho') }}">Tồn kho</a>
                     <a class="nav-link {{ request()->routeIs('admin.don-hang.*') ? 'active' : '' }}" href="{{ route('admin.don-hang.index') }}">Đơn hàng</a>
                     <a class="nav-link {{ request()->routeIs('admin.ma-giam.*') ? 'active' : '' }}" href="{{ route('admin.ma-giam.index') }}">Mã giảm giá</a>
                     <a class="nav-link {{ request()->routeIs('admin.tai-khoan.*') ? 'active' : '' }}" href="{{ route('admin.tai-khoan.index') }}">Tài khoản</a>
                     <a class="nav-link {{ request()->routeIs('admin.thong-ke') ? 'active' : '' }}" href="{{ route('admin.thong-ke') }}">Thống kê</a>
                     <a class="nav-link {{ request()->routeIs('admin.nhan-vat.*') ? 'active' : '' }}" href="{{ route('admin.nhan-vat.index') }}">Nhân vật</a>
            </nav>
            <main class="col-md-10">
                @if (session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
                @if (session('loi')) <div class="alert alert-danger">{{ session('loi') }}</div> @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>