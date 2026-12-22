<?php

namespace App\Http\Controllers\Api\V1\Admin\Teachers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Teachers\TeacherPositionRequest;
use App\Services\Academic\TeacherPositionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeacherPositionController extends Controller
{
    public function __construct(protected TeacherPositionService $teacherPositionService)
    {}

    public function store(TeacherPositionRequest $request): JsonResponse
    {
        $assignment = $this->teacherPositionService->assignPosition(
            $request->validated()
        );

        return response()->json([
            'message' => 'Berhasil Menetapkan Jabatan Guru',
            'Data' => $assignment,
        ], 201);
    }

    public function history(int $teacherId): JsonResponse
    {
        $history = $this->teacherPositionService
            ->getTeacherPositionHistory($teacherId);

        if ($history === null) {
            return response()->json([
                'message' => 'Guru Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Megambil Riwayat Jabatan Guru',
            'data' => $history,
        ], 200);
    }

    public function end(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'ended_at' => ['nullable', 'date'],
        ]);

        $assignment = $this->teacherPositionService->endAssignment($id, $validated['ended_at'] ?? null);

        if (!$assignment) {
            return response()->json([
                'message' => 'Penugasan Jabatan Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Mengakhiri Penugasan Jabatan',
        ], 200);
    }

    public function reactivate(int $id): JsonResponse
    {
        $assignment = $this->teacherPositionService->reactivateAssigment($id);

        if (!$assignment) {
            return response()-> json([
                'message' => 'Penugasan Jabatan Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Mengaktifkan Kembali Penugasan Jabatan',
            'data' => $assignment,
        ], 200);
    }
}
