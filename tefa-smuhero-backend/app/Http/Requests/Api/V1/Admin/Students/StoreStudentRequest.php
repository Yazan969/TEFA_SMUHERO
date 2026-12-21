<?php

namespace App\Http\Requests\Api\V1\Admin\Students;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    //perlu peninjauan karna enum
    public function rules(): array
    {
        return [
            'student_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'student_number')
            ],
            'national_student_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'national_student_number')
            ],
            'name' => ['required', 'string', 'max:150'],
            'gender' => ['required', 'string', 'max:20'],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'address' => ['required', 'string'],
            'phone_number' => ['required', 'string', 'max:30'],
            'parent_name' => ['required', 'string', 'max:150']
        ];
    }

    // public function messages(): array
    // {
    //     return [
    //         'student_number.required' => 'Nomor induk siswa wajib diisi.',
    //         'student_number.unique' => 'Nomor induk siswa sudah terdaftar.',
    //         'national_student_number.required' => 'NISN wajib diisi.',
    //         'national_student_number.unique' => 'NISN sudah terdaftar.',
    //         'name.required' => 'Nama siswa wajib diisi.',
    //         'name.max' => 'Nama siswa maksimal 150 karakter.',
    //         'gender.required' => 'Jenis kelamin wajib diisi.'
    //         'birth_place.required' => 'Tempat lahir wajib diisi.',
    //         'birth_date.required' => 'Tanggal lahir wajib diisi.',
    //         'birth_date.date' => 'Format tanggal lahir tidak valid.',
    //         'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
    //         'address.required' => 'Alamat wajib diisi.',
    //         'phone_number.required' => 'Nomor telepon wajib diisi.',
    //         'phone_number.max' => 'Nomor telepon maksimal 30 karakter.',
    //         'parent_name.required' => 'Nama orang tua/wali wajib diisi.',
    //         'status.in' => 'Status siswa tidak valid.',
    //     ];
    // }
}
