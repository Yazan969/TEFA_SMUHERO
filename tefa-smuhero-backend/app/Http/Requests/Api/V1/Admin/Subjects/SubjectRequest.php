<?php

namespace App\Http\Requests\Api\V1\Admin\Subjects;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
{
    // Mengizinkan request diproses.
    public function authorize(): bool
    {
        return true;
    }

    // Aturan validasi input Subject.
    public function rules(): array
    {
        // Mengambil ID dari parameter URL.
        $subjectId = $this->route('id');

        return [
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('subjects', 'code')->ignore($subjectId),
            ],

            'name' => [
                'required',
                'string',
                'max:100',
            ],

            'category' => [
                'required',
                'string',
                'max:50',
            ],

            'status' => [
                'required',
                'string',
                'max:30',
            ],
        ];
    }
}
