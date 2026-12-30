<?php

namespace App\Http\Requests\Api\V1\Admin\Classes;

use App\Enums\Academic\StatusEnum;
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
        $isCreating = $this->isMethod('post');

        return [
             'grade_level' => [
                $isCreating ? 'required' : 'sometimes',
                'string',
                'max:30',
                'in:X,XI,XII',
             ],

             'major_id' => [
                $isCreating ? 'required' : 'sometimes',
                'integer',
                'min:1',
                Rule::exists('majors', 'id')
                        ->where('status', StatusEnum::Active->value),

             ],

             'class_number' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
             ],

             'status' => [
                $isCreating ? 'required' : 'sometimes',
                'string',
                Rule::in([
                    StatusEnum::Active->value,
                    StatusEnum::Inactive->value,
                ]),
             ],

             'id' => ['prohibited'],
             'created_at' =>['prohibited'],
             'updated_at' => ['prohibited'],
        ];
    }
}
