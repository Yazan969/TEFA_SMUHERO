<?php
namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\SemesterRepositoryInterface;
use App\Models\Academic\Semester;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SemesterService{

    public function __construct(
        protected SemesterRepositoryInterface $semesterRepository
    ) {}

    public function getAllSemester(): Collection
    {
        return $this->semesterRepository->getAll();
    }
    public function getSemesterById(int|string $id): ?Semester
    {
        return $this->semesterRepository->find($id);
    }
    public function createSemester(array $data): Semester
    {
        $data['status'] = 'inactive';
        return $this->semesterRepository->create($data);
    }
    public function updateSemester(int|string $id, array $data): ?Semester
    {
        $student = $this->semesterRepository->find($id);

        if(!$student){
            return null;
        }

        return $this->semesterRepository->update($id, $data);
    }
    public function deleteSemester(int|string $id): bool
    {
        $student = $this->semesterRepository->find($id);

        if(!$student){
            return false;
        }

        return $this->semesterRepository->delete($id);
    }

    public function activate(int $id): ?Semester
    {
        return DB::transaction(function() use($id){
            $exist = $this->semesterRepository->find($id);

            if(!$exist){
                return null;
            }

            foreach($this->semesterRepository->getAll() as $semester){
                if(
                    $semester->id !== $id &&
                    $semester->status === 'active'
                ){
                    $this->semesterRepository->update(
                        $semester->id,
                        ['status' => 'inactive']
                    );
                }
            }

            return $this->semesterRepository->update(
                $id,
                ['status' => 'active']
            );
        });
    }
}
?>