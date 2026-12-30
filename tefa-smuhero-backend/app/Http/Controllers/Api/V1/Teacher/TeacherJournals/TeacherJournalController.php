<?php

namespace App\Http\Controllers\Api\V1\Teacher\TeacherJournals;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Teacher\storeTeacherJournalRequest;
use App\Http\Requests\Api\V1\Teacher\updateTeacherJournalRequest;
use App\Services\Academic\TeacherJournalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeacherJournalController extends Controller
{
    public function __construct(
        protected TeacherJournalService $teacherJournalService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $data = $this->teacherJournalService->getAllTeacherJournalsByTeacherId($request->user()->id);

        return response()->json([
            'message' => 'Berhasil mengambil semua riwayat Jurnal',
            'data' => $data
        ]);
    }
    public function store(storeTeacherJournalRequest $request)
    {
        $data = $this->teacherJournalService->createTeacherJournals($request->validated());

        return response()->json([
            'message' => 'Jurnal berhasil dibuat',
            'data' => $data
        ]);
    }
    public function update(int|string $id, updateTeacherJournalRequest $request): JsonResponse
    {
        $data = $this->teacherJournalService->updateTeacherJournals($id, $request->validated());

        if (!$data) {
            return response()->json([
                'message' => 'Data Jurnal tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Data Jurnal telah diupdate',
            'data' => $data
        ]);
    }
    public function destroy(int|string $id): JsonResponse
    {
        $data = $this->teacherJournalService->deleteTeacherJournals($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data Jurnal tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Data Jurnal telah dihapus'
        ]);
    }
}
