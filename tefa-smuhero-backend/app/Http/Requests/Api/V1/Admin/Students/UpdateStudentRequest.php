<?php

namespace App\Http\Requests\Api\V1\Admin\Students;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    //perlu peninjauan karna enum
    public function rules(): array
    {
        $studentId = $this->route('id');

        return [
            'student_number' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'student_number')->ignore($studentId),
            ],
            'national_student_number' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'national_student_number')->ignore($studentId),
            ],
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'gender' => ['sometimes', 'required', 'string', 'max:20'],
            'birth_place' => ['sometimes', 'required', 'string', 'max:100'],
            'birth_date' => ['sometimes', 'required', 'date'],
            'address' => ['sometimes', 'required', 'string'],
            'phone_number' => ['sometimes', 'required', 'string', 'max:20'],
            'parent_name' => ['sometimes', 'required', 'string', 'max:150'],
            'status' => ['sometimes', 'required', 'string', 'max:30'],
        ];
    }
}
