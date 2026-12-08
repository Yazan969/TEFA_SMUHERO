
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Admin\Classes\ClassController;

// Mengelompokkan seluruh endpoint API V1 khusus Admin.
Route::prefix('v1/admin')->middleware('auth:sanctum')->group(function () {

    // Mendaftarkan seluruh route untuk pengelolaan kelas.
    Route::apiResource('classes', ClassController::class)

        // Mengubah parameter URL default {class} menjadi {id}.
        ->parameters([
            'classes' => 'id',
        ])

        // Menentukan operasi CRUD yang tersedia.
        ->only([
            'index',   // Menampilkan seluruh data kelas.
            'store',   // Menambahkan data kelas baru.
            'show',    // Menampilkan detail kelas berdasarkan ID.
            'update',  // Memperbarui data kelas berdasarkan ID.
            'destroy', // Menghapus data kelas berdasarkan ID.
        ]);
});
