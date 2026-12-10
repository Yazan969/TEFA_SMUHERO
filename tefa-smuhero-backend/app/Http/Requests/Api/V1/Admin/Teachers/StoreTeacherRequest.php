<?php

namespace App\Http\Requests\Api\V1\Admin\Teachers;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeacherRequest extends FormRequest
{

    // Mengizinkan request, sedangkan akses Admin akan dibatasi melalui middleware.
    public function authorize(): bool
    {
        return true;
    }

    // Menentukan aturan validasi akun User dan profil Teacher.
    public function rules(): array
    {
        return [
            // Validasi akun pengguna.
            'user' => ['required', 'array'],
            'user.name' => ['required', 'string', 'max:100'],
            'user.email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'user.password' => ['required', 'string', 'min:8'],
            'user.status' => ['required', 'boolean'],

            // Validasi profil guru.
            'teacher' => ['required', 'array'],
            'teacher.employee_number' => ['required', 'string', 'max:50', 'unique:teachers,employee_number'],
            'teacher.name' => ['required', 'string', 'max:150'],
            'teacher.gender' => ['required','string', 'max:20'],
            'teacher.birth_place' => ['nullable', 'string', 'max:100'],
            'teacher.birth_date' => ['nullable', 'date'],
            'teacher.phone_number' => ['required', 'string', 'max:30'],
            'teacher.status' => ['required', 'string', 'max:30'],
        ];
    }
}
