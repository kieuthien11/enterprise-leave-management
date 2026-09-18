<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Session;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
            ], 422);
        }
        
        $data = $validator->validated();
        $user = User::query()->with('position', 'department')->where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {

            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }
        
        // Tạo JWT token
        $token = JWTAuth::fromUser($user);
        
        // Lưu vào table sessions
        Session::create([
            'user_id' => $user->id,
            'token' => $token,
            'expired_at' => Carbon::now()->addDays(7),
        ]);
        
        return response()->json([
            'data' => [
                'access_token' => $token,
                'token_type' => 'bearer',
                'expires_in' => 788 * 24 * 60 * 60,
                'user' => $user
            ]
        ]);
    }

    public function logout(Request $request)
    {
        try {
            $token = JWTAuth::getToken();
            if ($token) {
                // Xóa session trong DB
                Session::where('token', $token)->delete();

                // Invalidate JWT
                JWTAuth::invalidate($token);
            }

            return response()->json([
                'message' => 'Logged out successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Logout failed'
            ], 500);
        }
    }

    public function me()
    {
        $user = JWTAuth::parseToken()->authenticate();
        $user = User::query()->with('position', 'department')->where('id', $user->id)->first();
        return response()->json([
            'data' => $user
        ]);
    }
}