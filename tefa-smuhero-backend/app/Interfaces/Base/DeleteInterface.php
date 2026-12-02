<?php

namespace App\Interfaces\Base;

interface DeleteInterface
{
    public function delete(mixed $id): bool;
}
