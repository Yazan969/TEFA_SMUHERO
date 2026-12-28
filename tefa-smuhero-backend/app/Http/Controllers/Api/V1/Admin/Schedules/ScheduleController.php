<?php

namespace App\Http\Controllers\Api\V1\Admin\Schedules;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Schedules\ScheduleRequest;
use App\Services\Academic\ScheduleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class ScheduleController extends Controller
{
    public function __construct(
        protected ScheduleService $scheduleService
    ) {}


    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 10);


        $perPage = max(1, min($perPage, 100));

        $schedules = $this->scheduleService->getAllSchedule($perPage);

                return response()->json([
                    'message' => 'berhasil mengambil data jadwal',
                    'data' => $schedules,
                ],200);
    }


    public function show(int $id): JsonResponse
    {
        $schedule = $this->scheduleService->getScheduleById($id);

        if (!$schedule) {
            return response()->json([
                'message' => 'jadwal tidak ditemukan',
            ],404);
        }

        return  response()->json([
            'message' =>'berhasil mengambil detail jadwal',
            'data' => $schedule,
        ],200);
    }

    public function store(ScheduleRequest $request): JsonResponse
    {
        $schedule = $this->scheduleService->createSchedule($request->validated()

        );

        return response()->json([
            'message' => 'berhasil menambahkan jadwal',
            'data' => $schedule,
        ],201);
    }


    public function update(ScheduleRequest $request, int $id): JsonResponse
    {
        $updateSchedule = $this->scheduleService->updateSchedule(
            $id,
            $request->validated()
        );

        if (!$updateSchedule) {
            return response()->json([
                'message' => 'jadwal tidak ditemukan',
            ],404);
        }


        return response()->json([
            'message' => 'berhasil memperbarui jadwal',
            'data' => $updateSchedule,
        ],200);
    }
}
