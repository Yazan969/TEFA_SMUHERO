<?php

namespace App\Http\Requests\Api\V1\Admin\Students;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreStudent extends FormRequest
{
    // Mengizinkan request diproses
    public function authorize(): bool
    {
        return true;
    }

    //Aturan validasi input Student
    public function rules(): array
        {
            $student = $this->route('id');
            return [
                'student_number' => ['required', 'string', 'max:255', Rule::unique('students', 'student_number')],
                'national_student_number' => ['required', 'string', 'max:255', Rule::unique('students', 'national_student_number')],
                'name' => ['required', 'string', 'max:150'],
                'gender' => ['required', 'string', 'max:20', Rule::in(['male', 'female'])],
                'birth_place' => ['required', 'string', 'max:100'],
                'birth_date' => ['required', 'date', 'before_or_equal:today'],
                'address' => ['required', 'string'],
                'phone_number' => ['required', 'string', 'max:30'],
                'parent_name' => ['required', 'string', 'max:150'],
                'status' => ['nullable', 'string', 'max:30', Rule::in(['active', 'inactive'])],
            ];
        }
}
