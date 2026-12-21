<?php

namespace App\Http\Controllers\Api\V1\Admin\Semesters;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Semesters\StoreSemesterRequest;
use App\Http\Requests\Api\V1\Admin\Semesters\UpdateSemesterRequest;
use App\Services\Academic\SemesterService;
use Illuminate\Http\JsonResponse;

class SemesterController extends Controller
{
    public function __construct(
        protected SemesterService $semesterService
    ){}
    public function index(): JsonResponse
    {
        $data = $this->semesterService->getAllSemester();

        return response()->json([
            'message' => 'Data Semester telah diambil',
            'data' => $data
        ], 200);
    }
    public function show(int|string $id): JsonResponse
    {
        $data = $this->semesterService->getSemesterById($id);

        if(!$data){
            return response()->json([
            'message' => 'Data Semester tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Data Semester telah diambil',
            'data' => $data
        ], 200);
    }
    public function store(StoreSemesterRequest $request): JsonResponse
    {
        $data = $this->semesterService->createSemester($request->validated());

        return response()->json([
            'message' => 'Data Semester telah ditambahkan',
            'data' => $data
        ], 200);
    }
    public function update(UpdateSemesterRequest $request, int|string $id): JsonResponse
    {
        $data = $this->semesterService->updateSemester( $id, $request->validated());
        // $data = $this->semesterService->updateSemester($request->validated(), $id);

        if(!$data){
            return response()->json([
            'message' => 'Data Semester tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Data Semester telah diupdate',
            'data' => $data
        ], 200);
    }
    public function destroy(int|string $id): JsonResponse
    {
        $data = $this->semesterService->deleteSemester($id);
        // $data = $this->semesterService->deleteSemester($request->validated(), $id);

        if(!$data){
            return response()->json([
            'message' => 'Data Semester tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Data Semester telah dihapus',
            'data' => $data
        ], 200);
    }
    public function activate(int|string $id): JsonResponse
    {
        $data = $this->semesterService->activateSemester($id);

        if(!$data){
            return response()->json([
            'message' => 'Data Semester tidak ditemukan'
        ], 404);
    }
    
    return response()->json([
        'message' => 'Semester sudah diaktifkan'
    ], 200);
}
}