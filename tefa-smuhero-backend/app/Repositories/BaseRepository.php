<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

// BaseRepository merupakan class abstrak yang menyediakan
// implementasi operasi dasar untuk seluruh Repository.
abstract class BaseRepository
{
    // Menyimpan instance Model yang digunakan oleh Repository.
    protected Model $model;

    // Menerima Model melalui constructor agar setiap Repository
    // dapat menggunakan Model yang sesuai dengan kebutuhannya.
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    // Mengambil seluruh data dari tabel yang digunakan Model.
    public function getAll(): Collection
    {
        return $this->model->newQuery()->get();
    }

    // Mencari satu data berdasarkan ID.
    // Mengembalikan null apabila data tidak ditemukan.
    public function find(mixed $id): ?Model
    {
        return $this->model->newQuery()->find($id);
    }

    // Menambahkan data baru ke dalam tabel.
    // Mengembalikan Model dari data yang berhasil dibuat.
    public function create(array $data): Model
    {
        return $this->model->newQuery()->create($data);
    }

    // Memperbarui data berdasarkan ID.
    // findOrFail akan menghasilkan ModelNotFoundException
    // apabila data tidak ditemukan.
    public function update(mixed $id, array $data): Model
    {
        $record = $this->model->newQuery()->findOrFail($id);

        // Menyimpan perubahan data.
        $record->update($data);

        // Memuat ulang data agar nilai terbaru dikembalikan.
        return $record->refresh();
    }

    // Menghapus data berdasarkan ID.
    // Mengembalikan true jika penghapusan berhasil.
    public function delete(mixed $id): bool
    {
        $record = $this->model->newQuery()->findOrFail($id);

        return (bool) $record->delete();
    }
}
