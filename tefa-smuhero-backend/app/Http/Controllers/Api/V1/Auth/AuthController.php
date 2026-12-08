<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Register.
    public function register(Request $request)
    {
        try {
            $validate = $request->validate([
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
            ]);

            $user = User::create([
                'email' => $validate['email'],
                'password' => Hash::make($validate['password']),
                'status' => true,
            ]);

            $token = $user->createToken(
                'registration',
                ['complete-profile']
            )->plainTextToken;

            return response()->json([
                'message' => 'Register berhasil! Silakan melengkapi profil guru.!',
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email
                ],
                'registration_token' => $token,
            ], 201);

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Exception $e) {
            Log::error('Register error: ' . $e->getMessage(), [
                'exception' => $e
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat register',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Register Profile Guru.
    public function registerProfile(Request $request)
    {
        try {
            $user = $request->user();

            if ($user->teacher) {
                return response()->json([
                    'message' => 'Profile guru sudah pernah dilengkapi.'
                ], 409);
            }

            $validate = $request->validate([
                'employee_number' => 'required|string|max:50|unique:teachers,employee_number',
                'name' => 'required|string|max:150',
                'gender' => 'required|string|max:20',
                'birth_place' => 'nullable|string|max:150',
                'birth_date' => 'nullable|date',
                'phone_number' => 'required|string|max:30',
            ]);

            \Illuminate\Support\Facades\DB::transaction(function () use ($user, $validate) {
                $user->teacher()->create([
                    'employee_number' => $validate['employee_number'],
                    'name' => $validate['name'],
                    'gender' => $validate['gender'],
                    'birth_place' => $validate['birth_place'] ?? null,
                    'birth_date' => $validate['birth_date'] ?? null,
                    'phone_number' => $validate['phone_number'],
                    'status' => 'active',
                ]);

                $user->update([
                    'name' => $validate['name'],
                    'profile_completed_at' => now(),
                ]);
            });

            $user->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Profil guru berhasil dilengkapi.',
                'data' => [
                    'user_id' => $user->id,
                    'name' => $validate['name'],
                    'employee_number' => $validate['employee_number'],
                    'status' => 'active',
                ],
            ], 201);

        } catch (ValidationException $e) {
            throw $e;

        } catch (\Exception $e) {
            Log::error('Register profil error: ' . $e->getMessage(), [
                'exception' => $e
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat melengkapi profil guru.',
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

            $user = User::where('email', $credentials['email'])->first();

            if (!$user || !Hash::check($credentials['password'], $user->password)) {
                return response()->json([
                    'message' => 'Email atau password salah.',
                ], 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Login berhasil!',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'profile_completed' => $user->profile_completed_at !== null,
                ],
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
    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                    'message' => 'Logout berhasil!',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Logout error: ' . $e->getMessage());

            return response()->json([
                'message' => 'Terjadi kesalahan saat logout',
            ], 500);
        }
    }
}