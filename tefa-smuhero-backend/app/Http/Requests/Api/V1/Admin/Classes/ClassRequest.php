<?php

namespace App\Http\Requests\Api\V1\Admin\Classes;

use Illuminate\Foundation\Http\FormRequest;

class ClassRequest extends FormRequest
{
    // Menentukan apakah request diizinkan diproses.
    public function authorize(): bool
    {
        return true;
    }

    // Menentukan aturan validasi data kelas.
    public function rules(): array
    {
        return [
            // Tingkat kelas wajib berupa angka antara 10 sampai 12.
            'grade_level' => ['required', 'integer', 'between:10,12'],

            // Jurusan wajib diisi, berupa teks, maksimal 100 karakter.
            'major' => ['required', 'string', 'max:100'],
        ];
    }
}
