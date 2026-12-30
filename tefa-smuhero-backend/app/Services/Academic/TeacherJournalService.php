<?php
namespace App\Services\Academic;

use App\Enums\Academic\StatusEnum;
use App\Interfaces\Repositories\Academic\TeacherJournalRepositoryInterface;
use Illuminate\Http\Request;

class TeacherJournalService{
    public function __construct(
        protected TeacherJournalRepositoryInterface $teacherJournalsRepository
    ){}
    // menampilkan riwayat Jurnal semua guru
    public function getAllTeacherJournals()
    {
        return $this->teacherJournalsRepository->getAll();
    }

    // menampilkan SEMUA riwayat Jurnal suatu Guru berdasarkan id guru tersebut
    public function getAllTeacherJournalsByTeacherId(int|string $id)
    {
        return $this->teacherJournalsRepository->getAllTeacherJournalsByTeacherId($id);
    }

    // menampilkan 1 detail data berdasarkan id( ntah berguna atau gak, nunggu persetujuan)
    // public function getTeacherJournalById(){}
    public function createTeacherJournals(array $data)
    {
        $data['status'] = StatusEnum::Active;

        return $this->teacherJournalsRepository->create($data);
    }
    public function updateTeacherJournals(int|string $id, $data)
    {
        if(!$this->teacherJournalsRepository->find($id)){
            return null;
        }

        return $this->teacherJournalsRepository->update($id, $data);
    }
    public function deleteTeacherJournals(int|string $id)
    {
        if(!$this->teacherJournalsRepository->find($id)){
            return null;
        }

        return $this->teacherJournalsRepository->delete($id);
    }
}