<?php

namespace App\Http\Requests\Api\V1\Counseling;

use Illuminate\Foundation\Http\FormRequest;

class CounselingNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isCreating = $this->isMethod('post');

        return [
            'student_id' => [
                $isCreating ? 'required' : 'sometimes',
                'integer',
                'exists:students,id',
            ],

            'violation_id' => [
                $isCreating ? 'required' : 'sometimes',
                'integer',
                'exists:violations,id',
            ],

            'date' => [
                $isCreating ? 'required' : 'sometimes',
                'date',
            ],

            'notes' => [
                $isCreating ? 'required' : 'sometimes',
                'string',
            ],

            'follow_up_action' => [
                $isCreating ? 'required' : 'sometimes',
                'string',
            ],

            // Field ini dikelola oleh Service, bukan pengguna.
            'teacher_id' => [
                'prohibited',
            ],

            'status' => [
                'prohibited',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'student_id.required' => 'Siswa wajib dipilih.',
            'student_id.exists' => 'Siswa tidak ditemukan.',

            'violation_id.required' => 'Jenis pelanggaran wajib dipilih.',
            'violation_id.exists' => 'Jenis pelanggaran tidak ditemukan.',

            'date.required' => 'Tanggal konseling wajib diisi.',
            'date.date' => 'Format tanggal konseling tidak valid.',

            'notes.required' => 'Catatan konseling wajib diisi.',
            'follow_up_action.required' => 'Tindak lanjut wajib diisi.',

            'teacher_id.prohibited' => 'ID guru ditentukan otomatis oleh sistem.',
            'status.prohibited' => 'Status catatan ditentukan oleh sistem.',
        ];
    }
}
