@extends('layouts.auth')

@section('title', 'Đăng ký – Emo Loop')

@section('form')
<form method="POST" action="{{ route('register') }}" class="auth-form" novalidate>
    @csrf
    <div class="auth-field @error('name') invalid @enderror">
        <label for="name">Họ và tên</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Nguyễn Văn A" autocomplete="name" required autofocus>
        @error('name')<span class="auth-msg">{{ $message }}</span>@enderror
    </div>

    <div class="auth-field @error('email') invalid @enderror">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="ban@email.com" autocomplete="email" required>
        @error('email')<span class="auth-msg">{{ $message }}</span>@enderror
    </div>

    <div class="auth-field @error('so_dien_thoai') invalid @enderror">
        <label for="so_dien_thoai">Số điện thoại</label>
        <input id="so_dien_thoai" name="so_dien_thoai" type="tel" value="{{ old('so_dien_thoai') }}" placeholder="0901 234 567" autocomplete="tel" required>
        @error('so_dien_thoai')<span class="auth-msg">{{ $message }}</span>@enderror
    </div>

    <div class="auth-field @error('password') invalid @enderror">
        <label for="password">Mật khẩu</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required>
        @error('password')<span class="auth-msg">{{ $message }}</span>@enderror
    </div>

    <div class="auth-field">
        <label for="password_confirmation">Nhập lại mật khẩu</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
    </div>

    <button class="auth-btn" type="submit">Tạo tài khoản</button>
    <div class="auth-or"><span>hoặc</span></div>
    <a href="{{ route('google.redirect') }}" class="auth-google">
        <svg viewBox="0 0 48 48" width="20" height="20" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
        Đăng nhập bằng Google
    </a>
    <p class="auth-note">Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a></p>
</form>
@endsection