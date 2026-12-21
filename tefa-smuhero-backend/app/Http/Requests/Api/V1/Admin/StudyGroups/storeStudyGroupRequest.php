<?php

namespace App\Http\Requests\Api\V1\Admin\StudyGroup;

use Illuminate\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class storeStudyGroupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'school_class_id' => ['required','integer', 'exists:study_groups,school_class_id'],
            'semester_id' => ['required', 'integer'],
            'capacity' => ['required', 'integer']
        ];
    }
}
