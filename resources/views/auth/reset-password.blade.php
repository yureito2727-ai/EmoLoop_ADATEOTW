@extends('layouts.auth')

@section('title', 'Đặt mật khẩu mới – Emo Loop')

@section('form')
<form method="POST" action="{{ route('password.store') }}" class="auth-form" novalidate>
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="auth-field @error('email') invalid @enderror">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" autocomplete="email" required autofocus>
        @error('email')<span class="auth-msg">{{ $message }}</span>@enderror
    </div>

    <div class="auth-field @error('password') invalid @enderror">
        <label for="password">Mật khẩu mới</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required>
        @error('password')<span class="auth-msg">{{ $message }}</span>@enderror
    </div>

    <div class="auth-field">
        <label for="password_confirmation">Nhập lại mật khẩu mới</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
    </div>

    <button class="auth-btn" type="submit">Đặt mật khẩu mới</button>
</form>
@endsection
