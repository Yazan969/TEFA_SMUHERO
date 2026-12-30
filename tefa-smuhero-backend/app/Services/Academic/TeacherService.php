<?php

namespace App\Services\Academic;

use App\Interfaces\Repositories\Academic\TeacherRepositoryInterface;
use App\Models\Academic\Teacher;
use App\Models\User;
use App\Enums\Auth\UserStatus;
use App\Enums\Academic\StatusEnum;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeacherService
{
    // Menghubungkan service dengan TeacherRepository.
    public function __construct(protected TeacherRepositoryInterface $teacherRepository)
    {}

    // Membuat akun User dan profil Teacher dalam satu transaksi.
    public function createTeacher(array $userData, array $teacherData): Teacher
    {
        return DB::transaction(function () use ($userData, $teacherData){

            // menentukan status user
            $userData['status'] = 'active';

            // Membuat akun pengguna.
            $user = User::create($userData);

            // Memberikan role guru pada akun pengguna.
            $user->assignRole('guru');

            // Menghubungkan profil guru dengan akun pengguna.
            $teacherData['user_id'] = $user->id;
            
            // menyamakan nama teacher dengan user
            $teacherData['name'] = $user->name;

            // menentukan status profil guru
            $teacherData['status'] = 'active';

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

    // mengambil data registrasi guru untuk di accept
    public function getPendingRegistrations(): Collection
    {
        return $this->teacherRepository->getPendingRegistrations();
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

            $user = $teacher->user;

            $user->update([
                'status' => $status,
            ]);

            if ($status === 'inactive') {
                $user->tokens()->delete();
            }

            return $this->teacherRepository->update($id, [
                'status' => $status,
            ]);
        });
    }

    // menyutujui registrasi guru
    public function approveRegistration(int|string $id): Teacher
    {
        return DB::transaction(function () use ($id) {
            $teacher = $this->teacherRepository->find($id);

            if (!$teacher) {
                throw new \Illuminate\Database\Eloquent\ModelNotFoundException(
                    'Guru tidak ditemukan.'
                );
            }

            if (
                $teacher->status !== StatusEnum::Pending ||
                $teacher->user->status !== UserStatus::Pending
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Registrasi guru tidak dalam status pending.',
                ]);
            }

            $teacher->user()->update([
                'status' => 'active',
            ]);

            return $this->teacherRepository->update($id, [
                'status' => 'active',
            ]);
        });
    }

    // meolak registrasi guru
    public function rejectRegistration(int|string $id): Teacher
    {
        return DB::transaction(function () use ($id) {
            $teacher = $this->teacherRepository->find($id);

            if (!$teacher) {
                throw new \Illuminate\Database\Eloquent\ModelNotFoundException(
                    'Guru tidak ditemukan.'
                );
            }

            if (
                $teacher->status !== StatusEnum::Pending ||
                $teacher->user->status !== UserStatus::Pending
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Registrasi guru tidak dalam status pending.',
                ]);
            }

            $teacher->user()->update([
                'status' => 'rejected',
            ]);

            return $this->teacherRepository->update($id, [
                'status' => 'rejected',
            ]);
        });
    }
}
