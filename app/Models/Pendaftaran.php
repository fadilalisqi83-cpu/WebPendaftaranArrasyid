<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $fillable = [
        'user_id', 'status', 'catatan_admin', 'notif_dibaca',
        'nik', 'nama_lengkap', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'nama_ayah', 'nama_ibu', 'no_hp',
        'berkas_kk', 'berkas_akta', 'berkas_foto',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'notif_dibaca'  => 'boolean',
    ];

    /** Contoh: PPDB-2026-0007 (tahun kirim + nomor urut) */
    protected function nomorPendaftaran(): Attribute
    {
        return Attribute::get(
            fn () => sprintf('PPDB-%s-%04d', $this->created_at->format('Y'), $this->id)
        );
    }
}