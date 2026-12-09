<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdatePendaftaranRequest extends StorePendaftaranRequest
{
    public function authorize(): bool
    {
        $p = $this->route('pendaftaran');

        // hanya pemilik, dan yang sudah ditolak tidak boleh diubah lagi
        return $p->user_id === $this->user()->id && $p->status !== 'ditolak';
    }

    public function rules(): array
    {
        $rules = parent::rules();

        // NIK boleh sama dengan miliknya sendiri
        $rules['nik'] = [
            'required', 'digits:16',
            Rule::unique('pendaftaran', 'nik')->ignore($this->route('pendaftaran')),
        ];

        // Berkas tidak wajib dipilih ulang
        foreach (['berkas_kk', 'berkas_akta', 'berkas_foto'] as $kolom) {
            $rules[$kolom][0] = 'nullable';
        }

        return $rules;
    }
}