<?php

namespace App\Http\Requests\Api\V1\Admin\Teachers;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTeacherRequest extends FormRequest
{
    // Mengizinkan request, sedangkan akses Admin akan dibatasi melalui middleware.
    public function authorize(): bool
    {
        return true;
    }

    // Menentukan aturan validasi perubahan profil guru.
    public function rules(): array
    {
        return [
            // Nomor pegawai harus unik, kecuali milik guru yang sedang diperbarui.
            'employee_number' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('teachers', 'employee_number')
                    ->ignore($this->route('id')),
            ],

            // Validasi data profil guru.
            'name' =>  ['sometimes', 'required', 'string' ,'max:150'],
            'gender' => ['sometimes', 'required', 'string', 'max:20'],
            'birth_place' => ['sometimes', 'nullable', 'string', 'max:100'],
            'birth_date' => ['sometimes', 'nullable', 'date'],
            'phone_number' => ['sometimes', 'required', 'string', 'max:30'],
            'status' => ['sometimes', 'required', 'string', 'max:30'],
        ];
    }
}
