<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendaftaranRequest;
use App\Http\Requests\UpdatePendaftaranRequest;
use App\Models\BukaTutupPendaftaran;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Storage;

class FormulirController extends Controller
{
    public function panduan()
    {
        $bukaTutup = BukaTutupPendaftaran::ambil();

        return view('user.formulir.panduan', [
            'keadaan' => $bukaTutup->keadaan(),
            'pesan'   => $bukaTutup->pesan(),
        ]);
    }

    public function create()
    {
        return view('user.formulir.isi');
    }

    public function store(StorePendaftaranRequest $request)
    {
        $data = $request->validated();
        unset($data['setuju']);

        // Berkas disimpan privat (tidak bisa dibuka lewat link langsung)
        $data['berkas_kk']   = $request->file('berkas_kk')->store('berkas/kk');
        $data['berkas_akta'] = $request->file('berkas_akta')->store('berkas/akta');
        $data['berkas_foto'] = $request->file('berkas_foto')->store('berkas/foto');
        $data['status']       = 'menunggu';
        $data['notif_dibaca'] = false;   // supaya popup "menunggu" muncul di dashboard

        $request->user()->pendaftaran()->create($data);

        return redirect()->route('dashboard');
    }

    public function edit(Pendaftaran $pendaftaran)
    {
        abort_unless($pendaftaran->user_id === auth()->id(), 403);
        abort_if($pendaftaran->status === 'ditolak', 403);   // ditolak = final

        return view('user.formulir.perbaiki', compact('pendaftaran'));
    }

    public function update(UpdatePendaftaranRequest $request, Pendaftaran $pendaftaran)
    {
        $data = $request->validated();
        unset($data['setuju']);

        // Ganti berkas hanya kalau ada berkas baru
        $hapus = [];
        foreach (['berkas_kk' => 'kk', 'berkas_akta' => 'akta', 'berkas_foto' => 'foto'] as $kolom => $folder) {
            if ($request->hasFile($kolom)) {
                if ($pendaftaran->$kolom) {
                    $hapus[] = $pendaftaran->$kolom;
                }
                $data[$kolom] = $request->file($kolom)->store("berkas/$folder");
            } else {
                unset($data[$kolom]);
            }
        }

        // Yang sudah pernah ditinjau admin (diterima / perlu diperbaiki) menjadi "sudah diperbaiki".
        // Yang masih menunggu tetap menunggu, karena admin belum memeriksanya.
        $data['status'] = in_array($pendaftaran->status, ['diterima', 'perlu_perbaikan'], true)
            ? 'sudah_diperbaiki'
            : $pendaftaran->status;

        // Catatan admin sengaja TIDAK dihapus: dipakai admin sebagai pengingat saat memeriksa ulang
        $data['notif_dibaca'] = true;   // setelah perbaikan, orang tua ke histori (bukan popup)

        $pendaftaran->update($data);
        Storage::delete($hapus);   // hapus berkas lama setelah data tersimpan

        return redirect()->route('histori.index')
            ->with('success', 'Perbaikan sudah kami terima. Status pendaftaran kembali menjadi menunggu verifikasi.');
    }
}