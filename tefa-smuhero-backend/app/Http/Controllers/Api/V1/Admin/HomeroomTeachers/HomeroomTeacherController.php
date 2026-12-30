<?php

namespace App\Http\Controllers\Api\V1\Admin\HomeroomTeachers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\HomeroomTeacher\StoreHomeroomTeacherRequest;
use App\Http\Requests\Api\V1\Admin\HomeroomTeacher\UpdateHomeroomTeacherRequest;
use App\Services\Academic\HomeroomTeacherService;
use Illuminate\Http\JsonResponse;

class HomeroomTeacherController extends Controller
{
    public function __construct(
        protected HomeroomTeacherService $homeroomTeacherService

    ) {}

    public function index(): JsonResponse
    {
        $data = $this->homeroomTeacherService->getAllHomeroomTeacher();

        return response()->json([
            'message' => 'Berhasil mengambil data Wali Kelas',
            'data' => $data
        ], 200);
    }
    public function show(int|string $id): JsonResponse
    {
        $data = $this->homeroomTeacherService->getHomeroomTeacherById($id);

        if(!$data){
            return response()->json([
            'message' => 'Data Wali Kelas tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengambil data Wali Kelas',
            'data' => $data
        ], 200);
    }
    public function store(StoreHomeroomTeacherRequest $request): JsonResponse
    {
        $data = $this->homeroomTeacherService->createHomeroomTeacher($request->validated());

        return response()->json([
            'message' => 'Berhasil membuat data Wali Kelas',
            'data' => $data
        ], 200);
    }
    public function update(int|string $id, UpdateHomeroomTeacherRequest $request): JsonResponse
    {
        $data = $this->homeroomTeacherService->updateHomeroomTeacher($id, $request->validated());

        if(!$data){
            return response()->json([
            'message' => 'Data Wali Kelas tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengupdate data Wali Kelas',
            'data' => $data
        ], 200);
    }
    public function destroy(int|string $id): JsonResponse
    {
        $data = $this->homeroomTeacherService->deleteHomeroomTeacher($id);

        if(!$data){
            return response()->json([
            'message' => 'Data Wali Kelas tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Berhasil menghapus data Wali Kelas',
            'data' => $data
        ], 200);
    }
    public function activateTeacher(int|string $id): JsonResponse
    {
        $data = $this->homeroomTeacherService->activateHomeroomTeacher($id);

        if(!$data){
            return response()->json([
            'message' => 'Data Wali Kelas tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Berhasil mengaktifkan data Wali Kelas',
            'data' => $data
        ], 200);
    }
    public function inactivateTeacher(int|string $id): JsonResponse
    {
        $data = $this->homeroomTeacherService->inactivateHomeroomTeacher($id);

        if(!$data){
            return response()->json([
            'message' => 'Data Wali Kelas tidak ditemukan'
        ], 404);
        }

        return response()->json([
            'message' => 'Berhasil menonaktifkan data Wali Kelas',
            'data' => $data
        ], 200);
    }
}
