<?php

namespace App\Interfaces\Repositories\Academic;

use App\Interfaces\Base\FindInterface;
use App\Interfaces\Base\CreateInterface;
use App\Interfaces\Base\UpdateInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
//kontrak khusus rwpository subject
//hanya mewarisi operasi yang dibutuhkan oleh fitur subject
interface SubjectRepositoryInterface extends
FindInterface,
CreateInterface,
UpdateInterface
{
    //mengambil data subject menggunakan pagination
    //nilai default jumlah data per halamanadalah 10
    public function paginate(int $perPage = 10): LengthAwarePaginator;
}