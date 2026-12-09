<?php

namespace App\Http\Controllers\Api\V1\Admin\Subjects;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Subjects\SubjectRequest;
use App\Services\Academic\SubjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function __construct(
        protected SubjectService $subjectService
    ) {}

    public function index(Request $request): JsonResponse
    {
        // Mengambil jumlah data per halaman, default 10.
        $perPage = (int) $request->query('per_page', 10);

        // Membatasi jumlah minimal 1 dan maksimal 100.
        $perPage = max(1, min($perPage, 100));

        $subjects = $this->subjectService->getAllSubjects($perPage);

        return response()->json([
            'message' => 'Berhasil Mengambil Data Mapel',
            'data' => $subjects,
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $subject = $this->subjectService->getSubjectById($id);

        if (!$subject) {
            return response()->json([
                'message' => 'Mapel Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Mengambil Detail Mapel',
            'data' => $subject,
        ], 200);
    }

    public function store(SubjectRequest $request): JsonResponse
    {
        $subject = $this->subjectService->createSubject(
            $request->validated()
        );

        return response()->json([
            'message' => 'Berhasil Menambahkan Mapel',
            'data' => $subject,
        ], 201);
    }

    public function update(SubjectRequest $request, int $id): JsonResponse
    {
        $updatedSubject = $this->subjectService->updateSubject(
            $id,
            $request->validated()
        );

        if (!$updatedSubject) {
            return response()->json([
                'message' => 'Mapel Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Memperbarui Mapel',
            'data' => $updatedSubject,
        ], 200);
    }
}
