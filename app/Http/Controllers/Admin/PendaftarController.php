<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendaftarController extends Controller
{
    private const STATUS = ['menunggu', 'sudah_diperbaiki', 'perlu_perbaikan', 'diterima', 'ditolak'];

    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));

        $status = $request->query('status');
        $status = in_array($status, self::STATUS, true) ? $status : null;

        $daftar = Pendaftaran::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where(function ($q) use ($cari) {
                    $q->where('nama_lengkap', 'like', "%{$cari}%")
                      ->orWhere('nik', 'like', "%{$cari}%");
                });
            })
            ->orderByRaw("FIELD(status, 'menunggu', 'sudah_diperbaiki', 'perlu_perbaikan', 'ditolak', 'diterima')")
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        // jumlah per status, untuk angka di tombol saring
        $jumlah = Pendaftaran::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.data-pendaftar', compact('daftar', 'cari', 'status', 'jumlah'));
    }

    public function show(Pendaftaran $pendaftaran)
    {
        return view('admin.detail-pendaftar', compact('pendaftaran'));
    }

    public function keputusan(Request $request, Pendaftaran $pendaftaran)
    {
        $data = $request->validate([
            'status'        => ['required', 'in:diterima,perlu_perbaikan,ditolak'],
            'catatan_admin' => ['required_if:status,perlu_perbaikan,ditolak', 'nullable', 'string', 'max:1000'],
        ], [
            'status.required'           => 'Pilih keputusan terlebih dahulu.',
            'status.in'                 => 'Keputusan tidak valid.',
            'catatan_admin.required_if' => 'Catatan wajib diisi agar orang tua tahu alasannya.',
            'catatan_admin.max'         => 'Keterangan maksimal 1000 karakter.',
        ]);

        $data['notif_dibaca'] = false;   // supaya muncul sebagai popup di dashboard orang tua

        $pendaftaran->update($data);

        return redirect()->route('admin.pendaftar.show', $pendaftaran)
            ->with('success', 'Keputusan tersimpan dan sudah tampil di histori orang tua.');
    }

    public function berkas(Pendaftaran $pendaftaran, string $jenis)
    {
        $kolom = ['kk' => 'berkas_kk', 'akta' => 'berkas_akta', 'foto' => 'berkas_foto'][$jenis] ?? null;

        abort_unless($kolom && $pendaftaran->$kolom, 404);
        abort_unless(Storage::exists($pendaftaran->$kolom), 404);

        return Storage::response($pendaftaran->$kolom);   // tampil di browser
    }

    public function rekap(Request $request)
{
    $cari = trim((string) $request->query('cari'));

    $status = $request->query('status');
    $status = in_array($status, self::STATUS, true) ? $status : null;

    $query = Pendaftaran::query()
        ->when($status, fn ($q) => $q->where('status', $status))
        ->when($cari !== '', function ($q) use ($cari) {
            $q->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                  ->orWhere('nik', 'like', "%{$cari}%");
            });
        })
        ->orderBy('id');

    $label = [
        'menunggu'         => 'Menunggu verifikasi',
        'sudah_diperbaiki' => 'Sudah diperbaiki',
        'perlu_perbaikan'  => 'Perlu diperbaiki',
        'diterima'         => 'Diterima',
        'ditolak'          => 'Ditolak',
    ];

    // cegah rumus berbahaya di Excel, dan jaga angka panjang tetap utuh
    $teks  = fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : (string) $v;
    $angka = fn ($v) => ($v === null || $v === '') ? '' : '="' . $v . '"';

    $namaFile = 'rekap-pendaftar-' . now()->format('Ymd-His') . '.csv';

    return response()->streamDownload(function () use ($query, $label, $teks, $angka) {
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");   // supaya Excel membaca huruf dengan benar

        fputcsv($out, [
            'No. pendaftaran', 'NIK', 'Nama lengkap', 'Jenis kelamin', 'Tempat lahir',
            'Tanggal lahir', 'Nama ayah', 'Nama ibu', 'No. HP', 'Status',
            'Catatan admin', 'Tanggal kirim', 'Terakhir diubah',
        ], ';', '"', '');

        foreach ($query->cursor() as $p) {
            fputcsv($out, [
                $p->nomor_pendaftaran,
                $angka($p->nik),
                $teks($p->nama_lengkap),
                $teks($p->jenis_kelamin),
                $teks($p->tempat_lahir),
                $p->tanggal_lahir?->format('Y-m-d'),
                $teks($p->nama_ayah),
                $teks($p->nama_ibu),
                $angka($p->no_hp),
                $label[$p->status] ?? $p->status,
                $teks($p->catatan_admin),
                $p->created_at->format('Y-m-d H:i'),
                $p->updated_at->format('Y-m-d H:i'),
            ], ';', '"', '');
        }

        fclose($out);
    }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
}
}