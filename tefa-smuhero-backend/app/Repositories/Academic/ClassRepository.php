<?php

namespace App\Repositories\Academic;

use App\Interfaces\Repositories\Academic\ClassRepositoryInterface;
use App\Models\Academic\SchoolClass;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;


// Repository khusus untuk mengelola data kelas.
class ClassRepository extends BaseRepository implements ClassRepositoryInterface
{
    // Menghubungkan BaseRepository dengan model SchoolClass.
    public function __construct()
    {
        parent::__construct(new SchoolClass());
    }

    // mengambil seluruh kelas beserta data jurusan nya.
    public function getAll(): Collection
    {
        return SchoolClass::with('major')->get();
    }

    // mengambil detil kelas beserta data jurusan nya
    public function find(mixed $id): ?SchoolClass
    {
        return SchoolClass::with('major')->find($id);
    }

    // membuat kelas baru dan memuat relasi jurusannya
    public function create(array $data): SchoolClass
    {
        $schoolClass = SchoolClass::create($data);

        return $schoolClass->load('major');

    }

    // memperbarui kelas dan memuat ulang relasi jurusan  nya
    public function update(mixed $id, array $data): SchoolClass
    {
        $schoolClass = SchoolClass::findOrFail($id);

        $schoolClass->update($data);

        return $schoolClass->refresh()->load('major');
    }

}