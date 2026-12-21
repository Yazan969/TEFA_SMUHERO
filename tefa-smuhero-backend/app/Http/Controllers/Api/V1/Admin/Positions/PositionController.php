<?php

namespace App\Http\Controllers\Api\V1\Admin\Positions;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Positions\PositionRequest;
use App\Services\Academic\PositionService;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;

class PositionController extends Controller
{
    // Menghubungkan Controller dengan PositionService.
    public function __construct(protected PositionService $positionService)
    {}

    // Mengambil seluruh data jabatan.
    public function index(): JsonResponse
    {
        $positions = $this->positionService->getAllPositions();

        return response()->json([
            'message' => 'Berhasil Mengambil Data Jabatan',
            'data' => $positions,
        ], 200);
    }

    // Mengambil detail jabatan berdasarkan ID.
    public function show(int $id): JsonResponse
    {
        $position = $this->positionService->getPositionById($id);

        if (!$position) {
            return response()->json([
                'message' => 'Jabatan Tidak Ditemukan',
            ], 404);
        }

        return response()->json([
            'message' => 'Berhasil Mengambil Detail Jabatan',
            'data' => $position,
        ], 200);
    }

    // Menambahkan jabatan baru.
    public function store(PositionRequest $request): JsonResponse
    {
        $position = $this->positionService->createPosition(
            $request->validated()
        );

        return response()->json([
            'message' => 'Berhasil Menambahkan Jabatan',
            'data' => $position,
        ], 201);
    }

    // Memperbarui jabatan berdasarkan ID.
    public function update(PositionRequest $request, int $id): JsonResponse
    {
        $position = $this->positionService->updatePosition(
            $id,
            $request->validated()
        );

        if (!$position) {
            return response()->json([
                'message' => 'Jabatan Tidk Ditemukan',
                'data' => $position,
            ], 200);
        }

        return response()->json([
            'message' => 'Berhasil Memperbarui Jabatan',
            'data' => $position
        ], 200);
    }

    // Menghapus jabatan berdasarkan ID.
    public function destroy(int $id): JsonResponse
    {
        try {
            $deleted = $this->positionService->deletePosition($id);

            if (!$deleted) {
                return response()->json([
                    'message' => 'Jabatan Tidak Ditemukan',
                ], 404);
            }

            return response()->json([
                'message' => 'Berhasil Menghapus Jabatan',
            ], 200);
        } catch (QueryException $exception) {
            
            // Mencegah penghapusan jabatan yang masih memiliki riwayat penugasan.
            return response()->json([
                'message' => 'Jabatan Tidak Dapat Dihapus Karena Memiliki Riwayat Penugasan Guru'
            ], 409);
        }
    }


}
