<?php

namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\TeacherRepositoryInterface;
use App\Models\Academic\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class TeacherService
{
    // Menghubungkan service dengan TeacherRepository.
    public function __construct(protected TeacherRepositoryInterface $teacherRepository)
    {}

    // Membuat akun User dan profil Teacher dalam satu transaksi.
    public function createTeacher(array $userData, array $teacherData): Teacher
    {
        return DB::transaction(function () use ($userData, $teacherData){

            // Membuat akun pengguna.
            $user = User::create($userData);

            // Memberikan role guru pada akun pengguna.
            $user->assignRole('guru');

            // Menghubungkan profil guru dengan akun pengguna.
            $teacherData['user_id'] = $user->id;

            // Membuat profil guru melalui repository.
            return $this->teacherRepository->create($teacherData);
        });
    }

    //Mengambil seluruh data guru.
    public function getAllTeachers(): Collection
    {
        return $this->teacherRepository->getAll();
    }

    // mencari data guru berdasarkan id
    public function findTeacher(int|string $id): ?Teacher
    {
        return $this->teacherRepository->find($id);
    }

    // Memperbarui data guru berdasarkan ID.
    public function updateTeacher(int|string $id, array $data): Teacher
    {
        return $this->teacherRepository->update($id, $data);
    }

    // Menonaktifkan akun dan profil guru tanpa menghapus data permanen.
    public function deactivateTeacher(int|string $id): Teacher
    {
        return $this->updateTeacherStatus($id, 'inactive');
    }

    // mengubah status guru
    public function updateTeacherStatus(int|string $id, string $status): Teacher
    {
        return DB::transaction(function () use ($id, $status){
            $teacher = $this->teacherRepository->find($id);

            if (!$teacher) {
                throw new \Illuminate\Database\Eloquent\ModelNotFoundException(
                    'Guru tidak ditemukan.'
                );
            }

            $teacher->user()->update([
                'status' => $status,
            ]);

            return $this->teacherRepository->update($id, [
                'status' => $status,
            ]);
        });
    }
}
