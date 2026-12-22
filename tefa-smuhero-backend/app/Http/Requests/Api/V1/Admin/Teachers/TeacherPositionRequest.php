<?php

namespace App\Http\Requests\Api\V1\Admin\Teachers;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeacherPositionRequest extends FormRequest
{
    // Mengizinkan request, akses Admin dibatasi melalui middleware.
    public function authorize(): bool
    {
        return true;
    }

    // Menentukan aturan validasi penugasan jabatan.
    public function rules(): array
    {
        return [
            // Guru harus tersedia di tabel teachers.
            'teacher_id' => [
                'required',
                'integer',
                Rule::exists('teachers', 'id'),
            ],

            // Jabatan harus tersedia di tabel positions.
            'position_id' => [
                'required',
                'integer',
                Rule::exists('positions', 'id'),
            ],

            // Tanggal mulai boleh ditentukan oleh Admin.
            'assigned_at' => [
                'nullable',
                'date',
            ],

            // Tanggal berakhir boleh kosong.
            'ended_at' => [
                'nullable',
                'date',
                'after_or_equal:assigned_at',
            ],
        ];
    }
}
