<?php

namespace App\Services\Counseling;

use App\Enums\Academic\StatusEnum;
use App\Interfaces\Repositories\Counseling\CounselingNoteRepositoryInterface;
use App\Models\Counseling\CounselingNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class CounselingNoteService
{
    public function __construct(
        protected CounselingNoteRepositoryInterface $counselingNoteRepository
    ) {}

    // Mengambil catatan sesuai hak akses pengguna.
    public function getAllNotes(User $user): Collection
    {
        // Admin dan guru BK dapat melihat semua catatan.
        if ($user->hasRole('admin') || $this->isBkTeacher($user)) {
            return $this->counselingNoteRepository->getAllWithRelations();
        }

        // Guru biasa hanya dapat melihat catatannya sendiri.
        $teacher = $user->teacher;

        if (!$teacher) {
            abort(403, 'Profil guru tidak ditemukan.');
        }

        return $this->counselingNoteRepository
            ->getAllByTeacherWithRelations($teacher->id);
    }

   public function getNoteById(User $user, int $id): ?CounselingNote
{
    if ($user->hasRole('admin') || $this->isBkTeacher($user)) {
        return $this->counselingNoteRepository->findWithRelations($id);
    }

    $teacher = $user->teacher;

    if (!$teacher) {
        abort(403, 'Profil guru tidak ditemukan.');
    }

    return $this->counselingNoteRepository
        ->findByTeacherWithRelations($id, $teacher->id);
}
    // Memeriksa apakah guru memiliki jabatan BK aktif.
    private function isBkTeacher(User $user): bool
    {
        $teacher = $user->teacher;

        if (!$teacher) {
            return false;
        }

        return $teacher->activePositions()
            ->where('positions.code', 'BK')
            ->exists();
            
    }

    public function createNote(User $user, array $data): CounselingNote
    {
       if ($user->hasRole('admin')) {
        abort(403, 'admin tidak di perbolehkan membuat catatan conselling');
       }

       $teacher = $user->teacher;

       if (!$teacher) {
        abort(403, 'hanya pengguna dengan profil guru yang dapat membuat catatan konseling.');
       }

       $data['teacher_id'] = $teacher->id;
       $data['status'] = StatusEnum::Active;


       return $this->counselingNoteRepository->create($data);
    }


    public function updateNote(User $user, int $id, array $data): ?CounselingNote
    {
        $note = $this->getNoteById($user, $id);

        if (!$note) {
            return null;
        }

        unset($data['teacher_id'], $data['status']);

        return $this->counselingNoteRepository->update($id, $data);
    }


    public function deactivateNote(User $user, int $id): ? CounselingNote
    {
        $note = $this->getNoteById($user, $id);


        if (!$note) {
            return null;
        }

        return $this->counselingNoteRepository->update($id, [
            'status' => StatusEnum::Inactive,
        ]);
    }
}