<?php

namespace App\Http\Requests\Api\V1\Admin\Schedules;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class ScheduleRequest extends FormRequest
{
    // Mengizinkan request diproses.
    public function authorize(): bool
    {
        return true;
    }

    // Aturan validasi input Schedule.
    public function rules(): array
    {
        return [
            'subject_teacher_id' => [
                'required',
                'integer',
                'exists:subject_teachers,id',
            ],

            'day' => [
                'required',
                'string',
                'max:20',
            ],

            'start_time' => [
                'required',
                'date_format:H:i',
            ],

            'end_time' => [
                'required',
                'date_format:H:i',
                'after:start_time',
            ],
            'room' => [
                'required',
                'string',
                'max:50',
            ],

	    'status' => [
		'required',
		'string',
		Rule::in(['active', 'inactive']),
	     ],
        ];
    }
}
