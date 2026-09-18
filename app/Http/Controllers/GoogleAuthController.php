<?php

namespace App\Http\Controllers;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\User;
use App\Models\Session;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Carbon\Carbon;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->stateless()
            ->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')
                ->stateless()
                ->user();

            // Chỉ đăng nhập user đã tồn tại
            $user = User::query()
                ->with('position', 'department')
                ->where('email', $googleUser->getEmail())
                ->first();

            // Không tự tạo tài khoản
            if (!$user) {
                return redirect(
                    config('app.url') . '/login?error=' . urlencode(
                        'Email Google chưa được đăng ký trong hệ thống.'
                    )
                );
            }

            // Tạo JWT giống login thường
            $token = JWTAuth::fromUser($user);

            // Lưu session
            Session::create([
                'user_id' => $user->id,
                'token' => $token,
                'expired_at' => Carbon::now()->addDays(7),
            ]);

            // Chuyển token về frontend
            return redirect(
                config('app.url') .
                '/auth/google/success?token=' .
                urlencode($token)
            );

        } catch (\Exception $e) {

            return redirect(
                config('app.url') . '/login?error=' . urlencode(
                    'Đăng nhập Google thất bại.'
                )
            );
        }
    }
}