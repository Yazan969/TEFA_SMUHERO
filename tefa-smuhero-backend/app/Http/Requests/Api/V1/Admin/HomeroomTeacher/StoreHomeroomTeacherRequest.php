<?php

namespace App\Http\Requests\Api\V1\Admin\HomeroomTeacher;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHomeroomTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'teacher_id' => ['required','integer'],
            'study_group_id' => ['required','integer'],
            'assigned_date' => ['required', 'date'],
            'ended_date' => ['sometimes', 'required', 'date', 'nullable']
        ];
    }
}
