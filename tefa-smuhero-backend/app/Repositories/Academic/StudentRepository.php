<?php
namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\StudentRepositoryInterface;
use App\Models\Academic\Student;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Override;

class StudentRepository extends BaseRepository implements StudentRepositoryInterface
{
    
    public function __construct()
    {
	return parent::__construct(new Student());
    }
    
    public function findStudentByStudentNumber(string $studentNumber): ?Student
    {
        return $this->model
        ->newQuery()
        ->where('student_number', $studentNumber)
        ->first();
    }
}
?>