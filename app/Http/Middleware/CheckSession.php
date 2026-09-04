<?php

namespace App\Http\Middleware;
use Closure;

use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\Session;
use Carbon\Carbon;
use Exception;

class CheckSession
{
    public function handle($request, Closure $next)
    {
        try {
            // ✅ 1. Check có token không
            $token = JWTAuth::getToken();

            if (!$token) {
                return response()->json([
                    'message' => 'Token not provided'
                ], 401);
            }

            // ✅ 2. Parse token (check hợp lệ JWT luôn)
            $user = JWTAuth::parseToken()->authenticate();

            if (!$user) {
                return response()->json([
                    'message' => 'User not found'
                ], 401);
            }

            // ✅ 3. Check session DB
            $session = Session::where('token', (string)$token)->first();

            if (!$session) {
                return response()->json([
                    'message' => 'Session not found'
                ], 401);
            }

            // ✅ 4. Check expired
            if (Carbon::now()->gt($session->expired_at)) {
                return response()->json([
                    'message' => 'Session expired'
                ], 401);
            }

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 401);
        }

        return $next($request);
    }
}