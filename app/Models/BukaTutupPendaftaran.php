<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukaTutupPendaftaran extends Model
{
    protected $table = 'buka_tutup_pendaftaran';

    protected $fillable = ['buka', 'tanggal_tutup', 'kuota'];

    protected $casts = [
        'buka'          => 'boolean',
        'tanggal_tutup' => 'date',
        'kuota'         => 'integer',
    ];

    /** Ambil satu-satunya baris (dibuat otomatis kalau belum ada). */
    public static function ambil(): self
    {
        return static::first() ?? static::create(['buka' => false, 'kuota' => 30]);
    }

    /** Kursi yang terisi (yang ditolak tidak dihitung). */
   public function terisi(): int
    {
        return Pendaftaran::whereIn('status', ['menunggu', 'sudah_diperbaiki', 'perlu_perbaikan', 'diterima'])->count();
    }

    /** 'dibuka' | 'penuh' | 'tutup' */
    public function keadaan(): string
    {
        if (! $this->buka) {
            return 'tutup';
        }
        if ($this->tanggal_tutup && today()->gt($this->tanggal_tutup)) {
            return 'tutup';   // melewati tanggal tutup (otomatis)
        }
        if ($this->terisi() >= $this->kuota) {
            return 'penuh';
        }

        return 'dibuka';
    }

    public function terbuka(): bool
    {
        return $this->keadaan() === 'dibuka';
    }

    public function pesan(): string
    {
        return $this->keadaan() === 'penuh'
            ? 'Kuota pendaftaran sudah penuh.'
            : 'Pendaftaran sedang ditutup.';
    }
}