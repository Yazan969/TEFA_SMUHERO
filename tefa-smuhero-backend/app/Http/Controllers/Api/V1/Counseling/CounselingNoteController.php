<?php

namespace App\Http\Controllers\Api\V1\Counseling;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Counseling\CounselingNoteRequest;
use App\Services\Counseling\CounselingNoteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;


class CounselingNoteController extends Controller
{
    public function __construct(
        protected CounselingNoteService $counselingNoteService
    ) {}


    public function index(Request $request): JsonResponse
    {
        $note = $this->counselingNoteService->getAllNotes(
            $request->user()
        );

        return response()->json([
            'message' => 'berhasil mengambil daftar catatan konseling.',
            'data' => $notes,
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $note = $this->counselingNoteService->getNoteById(
            $request->user(),
            $id
        );

        if (!$note) {
            return response()->json([
                'message' => 'catatan konseling tidak di temukan',
            ],404);
        }

        return response()->json([
            'message' => 'berhasil mengambil detail catatan konseling.',
            'data' => $note,
        ]);
    }


    public function store(CounselingNoteRequest $request): JsonResponse
    {
        $note = $this->counselingNoteService->createNote(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'message' => 'berhasil membuat catatan conseling',
            'data' => $note,
        ],201);
    }

    public function update(CounselingNoteRequest $request, int $id): JsonResponse
    {
        $note = $this->counselingNoteService->updateNote(
            $request->user(),
            $id,
            $request->validated()
        );

        if (!$note) {
            return response()->json([
                'message' => 'catatan conseling tidak ditemukan',
            ],404);
        }

        return response()->json([
            'message' =>'berhasil memperbarui catatan konseling',
            'data' => $note,
        ]);
    }

    public function deactivate(Request $request, int $id): JsonResponse
    {
        $note = $this->counselingNoteService->deactivateNote(
            $request->user(),
            $id
        );

        if (!$note) {
            return response()->json([
                'message' => 'catatan konseling tidak di temukan',
            ],404);
        }

        return response()->json([
            'message' => 'berhasil menonaktifkan catatan konseling',
            'data' => $note,
        ]);
    }
}