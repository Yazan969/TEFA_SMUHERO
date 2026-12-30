<?php

namespace App\Http\Requests\Api\V1\Teacher;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class updateTeacherJournalRequest extends FormRequest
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
            'schedule_id' => ['sometimes', 'required', 'integer', 'exists:schedules,id'],
            'date' => ['sometimes', 'required', 'date'],
            'activity_title' => ['sometimes', 'required', 'string', 'max:30'],
            'activity_detail' => ['sometimes', 'required', 'string'],
            'notes' => ['sometimes', 'nullable', 'string'],
        ];
    }
}
