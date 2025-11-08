<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ penting untuk 'Auth::attempt' dan 'auth()->user()'
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Ambil data login
        $credentials = $request->only('email', 'password');

        // 🔥 Gunakan Auth::attempt agar Laravel mengenali fungsi login
        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Login gagal! Email atau password salah'], 401);
        }

        // Ambil user yang sedang login
        $user = Auth::user();

        // 🔥 Hapus semua token lama sebelum membuat yang baru
        $user->tokens()->delete();

        // Buat token baru
        $token = $user->createToken('auth_token')->plainTextToken;

        // Kembalikan response JSON
        return response()->json([
            'message' => 'Login berhasil',
            'token' => $token,
            'user' => $user
        ]);
    }
}
