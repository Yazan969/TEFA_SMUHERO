<?php

namespace App\Http\Controllers\Api\V1\Admin\Teachers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Teachers\StoreTeacherRequest;
use App\Http\Requests\Api\V1\Admin\Teachers\UpdateTeacherRequest;
use App\Services\Academic\TeacherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    // Menerima TeacherService melalui Dependency Injection.
    public function __construct(
        protected TeacherService $teacherService
    ) {}

    // Mengambil seluruh data guru.
    public function index(): JsonResponse
    {
        $teachers = $this->teacherService->getAllTeachers();

        return response()->json([
            'message' => 'Berhasil Mengambil Data Guru',
            'data' => $teachers,
        ], 200);
    }

    // Mengambil detail guru berdasarkan ID.
    public function show(int $id): JsonResponse
    {
        $teacher = $this->teacherService->findTeacher($id);

        if (!$teacher) {
            return response()->json([
                'message' => 'Guru Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Mengambil Detail Guru',
            'data' => $teacher,
        ], 200);
    }

    // Membuat akun User sekaligus profil Teacher.
    public function store(StoreTeacherRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $teacher = $this->teacherService->createTeacher(
            $validated['user'],
            $validated['teacher']
        );

        return response()->json([
            'message' => 'Berhasil Menambahkan Guru',
            'data' => $teacher,
        ], 201);
    }

    // Memperbarui profil guru berdasarkan ID.
    public function update(UpdateTeacherRequest $request, int $id): JsonResponse
    {
        // Memeriksa keberadaan data guru.
        $teacher = $this->teacherService->findTeacher($id);

        if (!$teacher) {
            return response()->json([
                'message' => 'Guru Tidak Ditemukan',
            ], 404);
        }

        $updatedTeacher = $this->teacherService->updateTeacher(
            $id,
            $request->validated()
        );

        return response()->json([
            'message' => 'Berhasil Memperbarui Data Guru',
            'data' => $updatedTeacher,
        ], 200);
    }

    // mengubah status dan akun guru
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['inactive']),
            ],
        ]);

        $teacher = $this->teacherService->findTeacher($id);

        if (!$teacher) {
            return response()->json([
                'message' => 'Guru tidak ditemukan.',
            ], 404);
        }

        $updatedTeacher = $this->teacherService->updateTeacherStatus(
            $id,
            $validated['status']
        );

        return response()->json([
            'message' => 'Berhasil memperbarui status guru!',
            'data' => $updatedTeacher,
        ], 200);
    }

    // Menonaktifkan guru tanpa menghapus data permanen.
    public function destroy(int $id): JsonResponse
    {
        // Memeriksa keberadaan data guru.
        $teacher = $this->teacherService->findTeacher($id);

        if (!$teacher) {
            return response()->json([
                'message' => 'Guru Tidak Ditemukan',
            ], 404);
        }

        $this->teacherService->deactivateTeacher($id);

        return response()->json([
            'message' => 'Berhasil Menonaktifkan Guru',
        ], 200);
    }

    // mengambil data registrasi guru yg menunggu persetujuan
    public function pendingRegistrations(): JsonResponse
    {
        $teachers = $this->teacherService->getPendingRegistrations();

        return response()->json([
            'message' => 'Berhasil mengambil daftar registrasi guru!',
            'data' => $teachers,
        ], 200);
    }

    // menyetujui registrasi guru 
    public function approveRegistration(int $id): JsonResponse
    {
        $teacher = $this->teacherService->approveRegistration($id);

        return response()->json([
            'message' => 'Registrasi guru berhasil disetujui!',
            'data' => $teacher
        ], 200);
    }

    // menolak registrasi guru
    public function rejectRegistration(int $id): JsonResponse
    {
        $teacher = $this->teacherService->rejectRegistration($id);

        return response()->json([
            'message' => 'Registrasi guru ditolak.',
            'data' => $teacher,
        ], 200);
    }
}
