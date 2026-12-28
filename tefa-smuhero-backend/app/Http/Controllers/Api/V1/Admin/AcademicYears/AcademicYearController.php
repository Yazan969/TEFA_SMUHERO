<?php

namespace App\Http\Controllers\Api\V1\Admin\AcademicYears;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\AcademicYears\AcademicYearRequest;
use App\Services\Academic\AcademicYearService;
use Illuminate\Http\JsonResponse;

class AcademicYearController extends Controller
{
    // Menerima AcademicYearService melalui dependency injection.
    public function __construct(
        protected AcademicYearService $academicYearService
    ) {}

    // Mengambil seluruh data tahun ajaran
    public function index(): JsonResponse
    {
        $academicYears = $this->academicYearService->getAllAcademicYears();

        return response()->json([
            'message' => 'Berhasil mengambil data tahun ajaran!',
            'data' => $academicYears,
        ], 200);
    }

    // Mengambil detail tahun ajaran berdasarkan ID.
    public function show(int $id): JsonResponse
    {
        $academicYear = $this->academicYearService->getAcademicYearById($id);

        if (!$academicYear) {
            return response()->json([
                'message' => 'Tahun ajaran tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil detail tahun ajaran',
            'data' => $academicYear,
        ], 200);
    }

    // Menambahkan tahun ajaran baru.
    public function store(AcademicYearRequest $request): JsonResponse
    {
        $academicYear = $this->academicYearService->createAcademicYear(
            $request->validated()
        );

        return response()->json([
            'message' => 'Berhasil menambahkan tahun ajaran!',
            'data' => $academicYear,
        ], 201);
    }

    // Memperbarui tahun ajaran berdasarkan ID.
    public function update(AcademicYearRequest $request, int $id): JsonResponse
    {
        $updatedAcademicYear = $this->academicYearService->updateAcademicYear(
            $id,
            $request->validated()
        );

        if (!$updatedAcademicYear) {
            return response()->json([
                'message' => 'Tahun ajaran tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil memperbarui tahun ajaran',
            'data' => $updatedAcademicYear,
        ], 200);
    }

    // Menghapus tahun ajaran berdasarkan ID.
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->academicYearService->deleteAcademicYear($id);

        if ($deleted === null) {
            return response()->json([
                'message' => 'Tahun ajaran tidak ditemukan.'
            ], 404);
        }

        if ($deleted === false) {
            return response()->json([
                'message' => 'Tahun ajaran tidak dapat dihapus karena masih memiliki data semester.'
            ], 409);
        }

        return response()->json([
            'message' => 'Berhasil menghapus tahun ajaran!',
        ], 200);
    }

    // Mengaktifkan tahun ajaran berdasarkan ID.
    public function activate(int $id): JsonResponse
    {
        $academicYear = $this->academicYearService->activateAcademicYear($id);

        if (!$academicYear) {
            return response()->json([
                'message' => 'Tahun ajaran tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengaktifkan tahun ajaran!',
            'data' => $academicYear,
        ], 200);
    }
}