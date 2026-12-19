<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // Bước 1: chuyển người dùng sang trang đăng nhập của Google
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // Bước 2: Google gửi người dùng quay lại đây kèm mã tạm
    public function callback()
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect('/login')->withErrors([
                'email' => 'Đăng nhập Google không thành công, vui lòng thử lại.',
            ]);
        }

        // Tìm theo google_id trước, không có thì tìm theo email
        $user = User::where('google_id', $google->getId())->first()
            ?? User::where('email', $google->getEmail())->first();

        if ($user) {
            // Tài khoản đã có: gắn google_id nếu chưa có
            if (! $user->google_id) {
                $user->google_id = $google->getId();
                $user->save();
            }
        } else {
            // Chưa có: tạo tài khoản mới, không có mật khẩu
            $user = User::create([
                'name' => $google->getName() ?: $google->getEmail(),
                'email' => $google->getEmail(),
                'google_id' => $google->getId(),
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, true);

        return redirect()->intended('/');
    }
}