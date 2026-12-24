<?php

namespace App\Http\Requests\Api\V1\Admin\StudyGroup;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class updateStudyGroupRequest extends FormRequest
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
        $studyGroupId = $this->route('id');

        return [
            'school_class_id' => [
                'sometimes',
                'required',
                'integer',
                Rule::unique('study_group', 'school_class_id')->ignore($studyGroupId)
            ],
            'semester_id' => ['sometimes', 'required', 'integer'],
            'capacity' => ['sometimes', 'required', 'integer']
        ];
    }
}
