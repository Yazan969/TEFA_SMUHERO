<?php

namespace App\Http\Controllers\Api\V1\Admin\TeacherJournals;

use App\Http\Controllers\Controller;
use App\Http\Requests\storeTeacherJournals;
use App\Services\Academic\TeacherJournalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeacherJournalController extends Controller
{
    public function __construct(
        protected TeacherJournalService $teacherJournalService
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->teacherJournalService->getAllTeacherJournals();

        return response()->json([
            'message' => 'Berhasil mengambil semua riwayat Jurnal',
            'data' => $data
        ]);
    }
    public function show(Request $request): JsonResponse
    {
        $data = $this->teacherJournalService->getAllTeacherJournalsByTeacherId($request->user()->id);

        return response()->json([
            'message' => 'Berhasil mengambil semua riwayat Jurnal',
            'data' => $data
        ]);
    }
}
