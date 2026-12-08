<?php

namespace App\Http\Requests\Api\V1\Admin\AcademicYears;

use Illuminate\Foundation\Http\FormRequest;

class AcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules (): array
    {
        return [
            'start_date' => [
                'required',
                'date'
            ],

            'end_date' => [
                'required',
                'date',
                'after:start_date',
            ],
        ];
    }
}