<?php

namespace App\Http\Requests\Api\V1\Teacher;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class storeTeacherJournalRequest extends FormRequest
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
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
            'date' => ['required', 'date'],
            'activity_title' => ['required', 'string', 'max:30'],
            'activity_detail' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
