<?php

namespace App\Http\Requests\Api\V1\Admin\Classes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'grade_level' => [
                'required',
                'string',
                'in:X,XI,XII',
            ],

            'major_id' => [
                'required',
                'integer',
                Rule::exists('majors', 'id')
                ->where('status', 'active'),
            ],

            'class_number' => [
                'required',
                'integer',
                'min:1',
            ],

            'status' => [
                'required',
                'string',
                Rule::in(['active', 'inactive']),
            ],
        ];
    }
}
