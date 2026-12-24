<?php

namespace App\Http\Requests\Api\V1\Admin\HomeroomTeacher;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateHomeroomTeacherRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'teacher_id' => ['sometimes', 'required','integer'],
            'study_group_id' => ['sometimes', 'required','integer'],
            'start_date' => ['sometimes', 'required', 'date'],
            'ended_date' => ['sometimes', 'required', 'date']
        ];
    }
}
