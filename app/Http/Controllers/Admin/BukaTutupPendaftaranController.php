<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BukaTutupPendaftaran;
use Illuminate\Http\Request;

class BukaTutupPendaftaranController extends Controller
{
    public function simpan(Request $request)
    {
        $bukaTutup = BukaTutupPendaftaran::ambil();
        $aksi = $request->input('aksi');

        if ($aksi === 'tutup') {
            $bukaTutup->update(['buka' => false]);

            return redirect()->route('admin.dashboard')->with('success', 'Pendaftaran ditutup.');
        }

        $data = $request->validate([
            'tanggal_tutup' => ['required', 'date', 'after_or_equal:today'],
            'kuota'         => ['required', 'integer', 'min:1', 'max:1000'],
        ], [
            'tanggal_tutup.required'       => 'Tanggal tutup wajib diisi.',
            'tanggal_tutup.date'           => 'Tanggal tutup tidak valid.',
            'tanggal_tutup.after_or_equal' => 'Tanggal tutup tidak boleh sebelum hari ini.',
            'kuota.required' => 'Kuota wajib diisi.',
            'kuota.integer'  => 'Kuota harus berupa angka.',
            'kuota.min'      => 'Kuota minimal 1.',
            'kuota.max'      => 'Kuota maksimal 1000.',
        ]);

        $bukaTutup->update([
            'tanggal_tutup' => $data['tanggal_tutup'],
            'kuota'         => $data['kuota'],
            'buka'          => $aksi === 'buka' ? true : $bukaTutup->buka,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', $aksi === 'buka' ? 'Pendaftaran dibuka.' : 'Perubahan disimpan.');
    }
}