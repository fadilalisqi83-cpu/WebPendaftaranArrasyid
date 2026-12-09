<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // buang spasi/tanda selain angka
        $this->merge([
            'nik'   => preg_replace('/\D/', '', (string) $this->input('nik')),
            'no_hp' => preg_replace('/\D/', '', (string) $this->input('no_hp')),
        ]);
    }

    public function rules(): array
    {
        return [
            'nik'           => ['required', 'digits:16', 'unique:pendaftaran,nik'],
            'nama_lengkap'  => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'tempat_lahir'  => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'nama_ayah'     => ['required', 'string', 'max:100'],
            'nama_ibu'      => ['required', 'string', 'max:100'],
            'no_hp'         => ['required', 'regex:/^(08|628)[0-9]{8,11}$/'],
            'berkas_kk'     => ['required', 'file', 'mimes:pdf,jpg,jpeg', 'max:5120'],
            'berkas_akta'   => ['required', 'file', 'mimes:pdf,jpg,jpeg', 'max:5120'],
            'berkas_foto'   => ['required', 'file', 'mimes:jpg,jpeg', 'max:5120'],
            'setuju'        => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nik'           => 'NIK',
            'nama_lengkap'  => 'Nama lengkap',
            'jenis_kelamin' => 'Jenis kelamin',
            'tempat_lahir'  => 'Tempat lahir',
            'tanggal_lahir' => 'Tanggal lahir',
            'nama_ayah'     => 'Nama ayah',
            'nama_ibu'      => 'Nama ibu',
            'no_hp'         => 'Nomor HP',
            'berkas_kk'     => 'Kartu Keluarga',
            'berkas_akta'   => 'Akta kelahiran',
            'berkas_foto'   => 'Pas foto',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'digits'   => ':attribute harus terdiri dari :digits angka.',
            'unique'   => ':attribute ini sudah terdaftar.',
            'nik.unique' => 'NIK ini sudah terdaftar. Periksa kembali NIK yang Anda isi.',
            'max.string' => ':attribute maksimal :max karakter.',
            'in'       => 'Pilihan :attribute tidak valid.',
            'date'     => ':attribute tidak valid.',
            'before'   => ':attribute harus sebelum hari ini.',
            'regex'    => 'Format :attribute tidak valid. Contoh: 081234567890.',
            'mimes'    => ':attribute harus berformat :values.',
            'file'     => ':attribute harus berupa berkas.',
            'uploaded' => ':attribute gagal diunggah. Pastikan ukurannya tidak melebihi batas.',
            'accepted' => 'Centang pernyataan ini sebelum mengirim formulir.',
            'berkas_kk.max'   => 'Ukuran Kartu Keluarga maksimal 5 MB.',
            'berkas_akta.max' => 'Ukuran akta kelahiran maksimal 5 MB.',
            'berkas_foto.max' => 'Ukuran pas foto maksimal 5 MB.',        ];
    }
}