<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AkreditasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can($this->isMethod('post') ? 'akreditasi_create' : 'akreditasi_edit');
    }

    public function rules(): array
    {
        return [
            'nama_dokumen' => 'required|string|max:255',
            'file' => ($this->isMethod('post') ? 'required' : 'nullable') . '|file|mimes:pdf|max:51200',
            'tagged_users' => 'nullable|array',
            'tagged_users.*' => 'integer|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_dokumen.required' => 'Nama dokumen wajib diisi',
            'nama_dokumen.max' => 'Nama dokumen maksimal 255 karakter',
            'file.required' => 'Dokumen wajib diunggah',
            'file.uploaded' => 'Dokumen gagal diunggah, ukuran file mungkin melebihi batas server',
            'file.file' => 'Dokumen harus berupa file',
            'file.mimes' => 'Dokumen harus berupa PDF',
            'file.max' => 'Dokumen maksimal 50MB',
            'tagged_users.*' => 'Pengguna yang di-tag tidak valid',
        ];
    }
}
