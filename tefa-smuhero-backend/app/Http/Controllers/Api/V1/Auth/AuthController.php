<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Register.
    public function register(Request $request)
    {
        try {
            $validate = $request->validate([
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8'
            ]);

            $user = User::create([
                'email' => $validate['email'],
                'password' => Hash::make($validate['password'])
            ]);

            return response()->json([
                'message' => 'Register berhasil!',
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email
                ]
            ], 201);

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Exception $e) {
            Log::error('Register error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Terjadi kesalahan saat register',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Login.
    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string'
            ]);

            if (!Auth::attempt($credentials)) {
                return response()->json([
                    'message' => 'Email atau password salah.',
                ], 401);
            }

            $user = Auth::user();

            return response()->json([
                'message' => 'Login berhasil!',
                'user' => $user,
            ], 200);
        } catch (ValidationException $e) {
            throw $e;

        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Terjadi kesalahan saat login.',
            ], 500);
        }
    }

    // Logout
    public function logout()
    {
        try {
            auth('api')->logout();

            return response()->json([
                'meta' => [
                    'code' => 200,
                    'status' => 'success',
                    'message' => 'Logout berhasil!',
                ],
            ], 200);

        } catch (\Exception $e) {
            Log::error('Logout error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Terjadi kesalahan saat logout',
            ], 500);
        }
    }
}