<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerateDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type'            => ['required', 'in:rpp,modul_ajar'],
            'subject'         => ['required', 'string', 'max:255'],
            'grade'           => ['required', 'string', 'max:100'],
            'topic'           => ['required', 'string', 'max:500'],
            'time_allocation' => ['required', 'string', 'max:100'],
            'learning_model'  => ['required', 'in:Project-Based Learning,Problem-Based Learning,Discovery Learning,Direct Instruction'],
        ];
    }

    public function messages(): array
    {
        return [
            'type.required'            => 'Jenis dokumen wajib dipilih.',
            'type.in'                  => 'Jenis dokumen tidak valid.',
            'subject.required'         => 'Mata pelajaran wajib diisi.',
            'grade.required'           => 'Kelas / Fase wajib diisi.',
            'topic.required'           => 'Topik / Materi wajib diisi.',
            'time_allocation.required' => 'Alokasi waktu wajib diisi.',
            'learning_model.required'  => 'Model pembelajaran wajib dipilih.',
            'learning_model.in'        => 'Model pembelajaran tidak valid.',
        ];
    }
}
