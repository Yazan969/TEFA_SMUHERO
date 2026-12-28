<?php

namespace App\Http\Requests\Api\V1\Admin\Majors;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MajorRequest extends FormRequest
{
    // mengizinkan request di proses.
    public function authorize(): bool
    {
        return true;
    }

    // aturan validasi input major
    public function rules(): array
    {
        // mengambil id dari parameter url
        $majorId = $this->route('id');

        return [
            'major_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('majors', 'major_name')->ignore($majorId),
            ],

            'status' => [
                'required',
                'string',
                Rule::in(['active', 'inactive']),
            ],
        ];
    }
}