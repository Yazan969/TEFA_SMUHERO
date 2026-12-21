<?php

namespace App\Http\Requests\Api\V1\Admin\Positions;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PositionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $positionId = $this->route('id');

        return [
            'name' => [
                'required',
                'string',
                'max:100'
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('positions', 'code')->ignore($positionId)
            ],

            'description' => [
                'nullable',
                'string'
            ],
        ];
    }
}
