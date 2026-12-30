<?php

namespace App\Http\Controllers\Api\V1\Admin\SubjectTeachers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\SubjectTeacher\ReplaceSubjectTeacherRequest;
use App\Http\Requests\Api\V1\Admin\SubjectTeacher\StoreSubjectTeacherRequest;
use App\Services\Academic\SubjectTeacherService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubjectTeacherController extends Controller
{
    public function __construct(protected SubjectTeacherService $subjectTeacherService)
    {}

    public function index(): JsonResponse
    {
        $data = $this->subjectTeacherService->getAllSubjectTeachers();

        return response()->json([
            'message' => 'Berhasil mengambil data pengampu mata pelajaran',
            'data' => $data,
        ], 200);
    }

    public function show(int|string $id): JsonResponse
    {
        $data = $this->subjectTeacherService->getSubjectTeacherById($id);

        if (!$data) {
            return response()->json([
                'message' => 'Data pengampu mata pelajaran tidak  ditemukan',
            ],404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil data pengampu mata pelajaran',
            'data' => $data,
        ], 200);
    }

    public function store(StoreSubjectTeacherRequest $request):JsonResponse
    {
        $data = $this->subjectTeacherService->createSubjectTeacher(
            $request->validated()
        );

        return response()->json([
            'message' => 'Berhasil menambahkan pengampu mata pelajaran',
            'data' => $data,
        ], 201);
    }

    public function replace(int $studyGroupId, int $subjectId, ReplaceSubjectTeacherRequest $request): JsonResponse
    {
        $data = $this->subjectTeacherService->replaceSubjectTeacher(
            $studyGroupId,
            $subjectId,
            (int) $request->validated('teacher_id')
        );

        return response()->json([
            'message' => 'Berhasil mengganti pengampu mata pelajaran',
            'data' => $data,
        ], 200);
    }
}
