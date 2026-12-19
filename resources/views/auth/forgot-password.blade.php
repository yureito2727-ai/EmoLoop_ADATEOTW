@extends('layouts.auth')

@section('title', 'Quên mật khẩu – Emo Loop')

@section('form')
<form method="POST" action="{{ route('password.email') }}" class="auth-form" novalidate>
    @csrf
    <p class="auth-note">Nhập email của bạn, chúng mình sẽ gửi đường dẫn để đặt mật khẩu mới.</p>

    @if (session('status'))
        <p class="auth-note">{{ session('status') }}</p>
    @endif

    <div class="auth-field @error('email') invalid @enderror">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="ban@email.com" autocomplete="email" required autofocus>
        @error('email')<span class="auth-msg">{{ $message }}</span>@enderror
    </div>

    <button class="auth-btn" type="submit">Gửi liên kết đặt lại mật khẩu</button>
    <p class="auth-note"><a href="{{ route('login') }}">Quay lại đăng nhập</a></p>
</form>
@endsection
