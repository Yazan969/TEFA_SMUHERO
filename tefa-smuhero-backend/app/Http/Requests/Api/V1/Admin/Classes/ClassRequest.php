<?php

namespace App\Http\Requests\Api\V1\Admin\Classes;

use Illuminate\Foundation\Http\FormRequest;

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

            'major' => [
                'required',
                'string',
                'max:100',
            ],
        ];
    }
}
