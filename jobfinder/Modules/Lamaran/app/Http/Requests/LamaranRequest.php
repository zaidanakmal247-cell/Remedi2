<?php

namespace Modules\Lamaran\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LamaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Saat ubah data, hanya pemilik lamaran yang diizinkan.
        $lamaran = $this->route('lamaran');

        return $lamaran === null || $lamaran->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        // CV wajib saat mengirim lamaran baru, opsional saat mengubah.
        $wajibCv = $this->route('lamaran') ? 'nullable' : 'required';

        return [
            'lowongan_id' => ['required', 'integer', 'exists:lowongans,id'],
            'deskripsi_lamaran' => ['required', 'string', 'max:1000'],
            'cv_file' => [$wajibCv, 'file', 'mimes:pdf,doc,docx', 'extensions:pdf,doc,docx', 'max:2048'],
        ];
    }
}
