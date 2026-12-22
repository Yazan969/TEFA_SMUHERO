<?php

namespace App\Http\Requests\Api\V1\Admin\Semesters;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSemesterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'academic_year_id' => ['sometimes', 'integer', 'exists:academic_years,id'],
            'name' => ['sometimes', 'string', 'max:50'],
            'status' => ['sometimes', 'string', 'max:30'], // atau Rule::enum(SemesterStatus::class) jika pakai Enum
        ];
    }
}
