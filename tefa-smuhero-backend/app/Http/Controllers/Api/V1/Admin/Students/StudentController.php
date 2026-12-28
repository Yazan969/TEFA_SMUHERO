<?php

namespace App\Http\Controllers\Api\V1\Admin\Students;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Students\StoreStudentRequest;
use App\Http\Requests\Api\V1\Admin\Students\UpdateStudentRequest;
use App\Services\Academic\StudentService;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    public function __construct(
        protected StudentService $studentService
    ) {}
    public function index(): JsonResponse
    {
        $data = $this->studentService->getAllStudents();

        return response()->json([
            'message' => 'Berhasil mengambil data Siswa',
            'data' => $data
        ], 200);
    }
    public function show(int|string $id): JsonResponse
    {
        $data = $this->studentService->getStudentById($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data Siswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil data Siswa',
            'data' => $data
        ], 200);
    }
    public function store(StoreStudentRequest $request): JsonResponse
    {

        $data = $this->studentService->createStudent($request->validated());

        return response()->json([
            'message' => 'Data Siswa telah ditambahkan',
            'data' => $data
        ], 201);
    }
    public function update(int|string $id, UpdateStudentRequest $request): JsonResponse
    {
        $data = $this->studentService->updateStudent($id, $request->validated());

        if (!$data) {
            return response()->json([
                'message' => 'Data Siswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Data Siswa telah diupdate',
            'data' => $data
        ], 200);
    }
    public function destroy(int|string $id): JsonResponse
    {
        $data = $this->studentService->deleteStudent($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data Siswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Data Siswa telah dihapus'
        ], 200);
    }
    public function activateStudent(int|string $id): JsonResponse
    {
        $data = $this->studentService->activateStudent($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data Siswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Data Siswa telah diaktifkan'
        ], 200);
    }
    public function inactivateStudent(int|string $id): JsonResponse
    {
        $data = $this->studentService->inactivateStudyGroup($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data Siswa tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Data Siswa telah dinonaktifkan'
        ], 200);
    }
}
