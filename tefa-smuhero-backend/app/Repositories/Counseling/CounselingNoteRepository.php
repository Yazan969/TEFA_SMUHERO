<?php

namespace App\Repositories\Counseling;

use App\Interfaces\Repositories\Counseling\CounselingNoteRepositoryInterface;
use App\Models\Counseling\CounselingNote;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class CounselingNoteRepository extends BaseRepository implements CounselingNoteRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(new CounselingNote());
    }

    // Mengambil seluruh catatan konseling beserta relasinya.
    public function getAllWithRelations(): Collection
    {
        return CounselingNote::with([
            'student',
            'violation',
            'teacher',
        ])->get();
    }

    // Mengambil catatan konseling milik guru tertentu.
    public function getAllByTeacherWithRelations(int $teacherId): Collection
    {
        return CounselingNote::with([
            'student',
            'violation',
            'teacher',
        ])
            ->where('teacher_id', $teacherId)
            ->get();
    }

    // Mengambil detail catatan berdasarkan ID.
    public function findWithRelations(int $id): ?CounselingNote
    {
        return CounselingNote::with([
            'student',
            'violation',
            'teacher',
        ])->find($id);
    }

    // Mengambil detail catatan berdasarkan ID dan pemiliknya.
    public function findByTeacherWithRelations(
        int $id,
        int $teacherId
    ): ?CounselingNote {
        return CounselingNote::with([
            'student',
            'violation',
            'teacher',
        ])
            ->where('teacher_id', $teacherId)
            ->find($id);
    }
}
