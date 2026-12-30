<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Enums\Academic\StatusEnum;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Enums\Auth\UserStatus;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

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

            $user = DB::transaction(function () use ($validate) {
                return User::create([
                    'email' => $validate['email'],
                    'password' => Hash::make($validate['password']),
                    'status' => UserStatus::Pending->value,
                ]);
            });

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
                'name' => 'required|string|max:100',
                'gender' => 'required|string|max:20',
                'birth_place' => 'required|string|max:100',
                'birth_date' => 'required|date',
                'phone_number' => 'required|string|max:30',
            ]);

                DB::transaction(function () use ($user, $validate) {
                $user->teacher()->create([
                    'employee_number' => $validate['employee_number'],
                    'name' => $validate['name'],
                    'gender' => $validate['gender'],
                    'birth_place' => $validate['birth_place'],
                    'birth_date' => $validate['birth_date'],
                    'phone_number' => $validate['phone_number'],
                    'status' => $user->status,
                ]);

                $user->update([
                    'name' => $validate['name'],
                    'profile_completed_at' => now(),
                ]);

                $user->assignRole('guru');
            });

            $user->currentAccessToken()->delete();

            return response()->json([
                'message' => 'Profil guru berhasil dilengkapi.',
                'data' => [
                    'user_id' => $user->id,
                    'name' => $validate['name'],
                    'employee_number' => $validate['employee_number'],
                    'status' => $user->status,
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

            switch ($user->status?->value) {
                case UserStatus::Pending->value:
                    return response()->json([
                        'message' => 'Akun Anda sedang menunggu persetujuan administrator.',
                    ], 403);

                case UserStatus::Rejected->value:
                    return response()->json([
                        'message' => 'Pendaftaran akun Anda ditolak.',
                    ], 403);

                case UserStatus::Inactive->value:
                    return response()->json([
                        'message' => 'Akun Anda sedang dinonaktifkan.',
                    ], 403);

                case UserStatus::Active->value:
                    break;

                default:
                    return response()->json([
                        'message' => 'Status akun tidak valid.',
                    ], 403);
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

    // Update Profil
    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $teacher = $user->teacher;

        if (!$teacher) {
            return response()->json([
                'message' => 'Profil guru belum tersedia.'
            ], 404);
        }

        $validated = $request->validate([
            'employee_number' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                'unique:teachers,employee_number,' . $teacher->id,
            ],
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'gender' => ['sometimes', 'required', 'string', 'max:20'],
            'birth_place' => ['sometimes', 'required', 'string', 'max:100'],
            'birth_date' => ['sometimes', 'required', 'date'],
            'phone_number' => ['sometimes', 'required', 'string', 'max:30'],
        ]);

        DB::transaction(function () use ($user, $teacher, $validated) {
            $teacher->update($validated);   

            if (array_key_exists('name', $validated)) {
                $user->update([
                    'name' => $validated['name'],
                ]);
            }
        });

        return response()->json([
            'message' => 'Profil berhasil diperbarui.',
            'data' => [
                'user_id' => $user->id,
                'name' => $user->name,
                'employee_number' => $teacher->employee_number,
                'gender' => $teacher->gender,
                'birth_place' => $teacher->birth_place,
                'birth_date' => $teacher->birth_date,
                'phone_number' => $teacher->phone_number,
            ],
        ]);
    }
}