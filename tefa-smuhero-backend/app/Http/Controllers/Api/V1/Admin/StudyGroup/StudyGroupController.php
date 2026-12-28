<?php

namespace App\Http\Controllers\Api\V1\Admin\StudyGroup;

use App\Http\Controllers\Controller;

use App\Http\Requests\Api\V1\Admin\StudyGroup\storeStudyGroupRequest;
use App\Http\Requests\Api\V1\Admin\StudyGroup\updateStudyGroupRequest;
use App\Services\Academic\StudyGroupService;
use Illuminate\Http\JsonResponse;

class StudyGroupController extends Controller
{
    public function __construct(
        protected StudyGroupService $studyGroupService
    ){}

    public function index(): JsonResponse
    {
        $data = $this->studyGroupService->getAllStudyGroup();

        return response()->json([
            'message' => 'Berhasil mengambil data Rombel',
            'data' => $data
        ], 200);
    }
    public function show(int|string $id): JsonResponse
    {
        $data = $this->studyGroupService->getStudyGroupById($id);

        if(!$data){
            return response()->json([
                'message' => 'Rombel tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil data Rombel',
            'data' => $data
        ], 200);
    }
    public function store(storeStudyGroupRequest $request): JsonResponse
    {
        $data = $this->studyGroupService->createStudyGroup($request->validated());

        return response()->json([
            'message' => 'Data Rombel berhasil ditambahkan',
            'data' => $data
        ], 201);
    }
    public function update(int|string $id, updateStudyGroupRequest $request): JsonResponse
    {
        $data = $this->studyGroupService->updateStudyGroup($id, $request->validated());

        if(!$data){
            return response()->json([
            'message' => 'Data Rombel tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Data Rombel berhasil diupdate',
            'data' => $data
        ], 200);
    }
    public function destroy(int|string $id): JsonResponse
    {
        $data = $this->studyGroupService->deleteStudyGroup($id);

        if(!$data){
            return response()->json([
            'message' => 'Data Rombel tidak ditemukan',
            'data' => $data
        ], 404);
        }

        return response()->json([
            'message' => 'Data Rombel berhasil ditambahkan',
            'data' => $data
        ], 200);
    }
    public function activate(int|string $id): JsonResponse
    {
        $data = $this->studyGroupService->activateStudyGroup($id);

        if(!$data){
            return response()->json([
            'message' => 'Rombel tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Rombel berhasil diaktifkan'
        ], 200);
    }
    
    public function inactivate(int|string $id): JsonResponse
    {
        $data = $this->studyGroupService->inactivateStudyGroup($id);

        if(!$data){
            return response()->json([
            'message' => 'Rombel tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Rombel berhasil dinonaktifkan'
        ], 200);
    }
}
