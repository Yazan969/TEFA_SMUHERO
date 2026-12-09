<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//mengambil data user yang sedang login
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//mengelompokkan seluru route V1 khusus admin
Route::prefix('v1/admin')->group(function () {

    //memanggil Route khusus pengelolaan kelas
    require __DIR__ . '/api/v1/admin/classes.php';

    //memanggil route khusus pengelolaan mata pelajaran/subjects
    require __DIR__ . '/api/v1/admin/subjects.php';
});
