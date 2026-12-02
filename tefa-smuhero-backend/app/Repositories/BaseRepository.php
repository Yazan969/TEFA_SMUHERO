<?php

namespace App\Repositories;

use App\Interfaces\Base\BaseInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

abstract class BaseRepository implements BaseInterface
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function getAll(): Collection
    {
        return $this->model->newQuery()->get();
    }

    public function find(mixed $id): ?Model
    {
        return $this->model->newQuery()->find($id);
    }

    public function create(array $data): Model
    {
        return $this->model->newQuery()->create($data);
    }

    public function update(mixed $id, array $data): Model
    {
        $record = $this->model->newQuery()->findOrFail($id);

        $record->update($data);

        return $record->refresh();
    }

    public function delete(mixed $id): bool
    {
        $record = $this->model->newQuery()->findOrFail($id);

        return (bool) $record->delete();
    }
}
