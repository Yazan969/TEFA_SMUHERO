<?php

namespace App\Http\Controllers\Api\V1\Admin\Classes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Classes\ClassRequest;
use App\Services\Academic\ClassService;
use Illuminate\Http\JsonResponse;

class ClassController extends Controller
{
    // Menerima ClassService melalui Dependency Injection.
    public function __construct(
        protected ClassService $classService
    ) {}

    // Mengambil seluruh data kelas.
    public function index(): JsonResponse
    {
        $classes = $this->classService->getAllClasses();

        return response()->json([
            'message' => 'Berhasil Mengambil Data Kelas',
            'data' => $classes,
        ], 200);
    }

    // Mengambil detail kelas berdasarkan ID.
    public function show(int $id): JsonResponse
    {
        $schoolClass = $this->classService->getClassById($id);

        if (!$schoolClass) {
            return response()->json([
                'message' => 'Kelas Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Mengambil Detail Kelas',
            'data' => $schoolClass,
        ], 200);
    }

    // Menambahkan kelas baru.
    public function store(ClassRequest $request): JsonResponse
    {
        $schoolClass = $this->classService->createClass(
            $request->validated()
        );

        return response()->json([
            'message' => 'Berhasil Menambahkan Kelas',
            'data' => $schoolClass,
        ], 201);
    }

    // Memperbarui kelas berdasarkan ID.
    public function update(ClassRequest $request, int $id): JsonResponse
    {
        $updatedClass = $this->classService->updateClass(
            $id,
            $request->validated()
        );

        if (!$updatedClass) {
            return response()->json([
                'message' => 'Kelas Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Memperbarui Kelas',
            'data' => $updatedClass,
        ], 200);
    }

    // Menghapus kelas berdasarkan ID.
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->classService->deleteClass($id);

        if (!$deleted) {
            return response()->json([
                'message' => 'Kelas Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Menghapus Kelas',
        ], 200);
    }
}