<?php

namespace App\Http\Controllers\Api\V1\Admin\Majors;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Majors\MajorRequest;
use App\Services\Academic\MajorService;
use Illuminate\Http\JsonResponse;

class MajorController extends Controller
{
    // Menerima MajorService melalui Dependency Injection.
    public function __construct(
        protected MajorService $majorService
    ) {}

    // Mengambil seluruh data jurusan.
    public function index(): JsonResponse
    {
        $majors = $this->majorService->getAllMajors();

        return response()->json([
            'message' => 'Berhasil Mengambil Data Jurusan',
            'data' => $majors,
        ], 200);
    }

    // Mengambil detail jurusan berdasarkan ID.
    public function show(int $id): JsonResponse
    {
        $major = $this->majorService->getMajorById($id);

        if (!$major) {
            return response()->json([
                'message' => 'Jurusan Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Mengambil Detail Jurusan',
            'data' => $major,
        ], 200);
    }

    // menambahkan jurusan baru.
    public function store(MajorRequest $request): JsonResponse
    {
        $major = $this->majorService->createMajor(
            $request->validated()
        );

        return response()->json([
            'message' => 'Berhasil Menambahkan Jurusan',
            'data' => $major,
        ], 201);
    }

    // Memperbaui jurusan berdasarkan ID.
    public function update(MajorRequest $request, int $id): JsonResponse
    {
        $updatedMajor = $this->majorService->updateMajor(
            $id,
            $request->validated()
        );

        if (!$updatedMajor) {
            return response()->json([
                'message' => 'Jurusan Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Memperbarui Jurusan',
            'data' => $updatedMajor,
        ], 200);
    }
}
