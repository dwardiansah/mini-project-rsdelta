<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Handle proses login dan mengembalikan token JWT.
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // 2. Implementasi Rate Limiting untuk mencegah brute force
        $key = Str::lower($request->input('email')) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return response()->json([
                'message' => 'Terlalu banyak percobaan login. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.'
            ], 429);
        }

        // 3. Coba otentikasi dengan kredensial
        $credentials = $request->only('email', 'password');
        if (!$token = JWTAuth::attempt($credentials)) {
            RateLimiter::hit($key, 60); // Cooldown 60 detik
            return response()->json([
                'errors' => ['email' => 'Email atau kata sandi tidak valid.']
            ], 401);
        }

        RateLimiter::clear($key); // Reset rate limiter jika berhasil

        // 4. Dapatkan data pengguna
        $user = JWTAuth::user();

        // 5. Kembalikan token dan data pengguna
        return response()->json([
            'accessToken' => $token,
            'token_type' => 'Bearer',
            // Contoh userAbilityRules bisa disesuaikan dengan role
            'userAbilityRules' => [
                ['action' => 'manage', 'subject' => 'all']
            ],
            'userData' => [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
                // Pastikan 'phone' ada di model User Anda
                'phone' => $user->phone ?? null,
                'role' => $user->role,
                'avatar' => $user->avatar ?? null,
            ]
        ]);
    }

    /**
     * Dapatkan detail pengguna yang sedang login.
     * @return \Illuminate\Http\JsonResponse
     */
    public function user()
    {
        return response()->json(JWTAuth::user());
    }

    /**
     * Invalidate token (logout).
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return response()->json([
            'message' => 'Berhasil keluar'
        ]);
    }

    /**
     * Refresh token JWT.
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return response()->json([
            'access_token' => auth()->refresh(),
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60
        ]);
    }
}
