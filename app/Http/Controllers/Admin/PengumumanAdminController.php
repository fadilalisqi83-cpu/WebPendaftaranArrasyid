<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanAdminController extends Controller
{
    public function index()
    {
        $daftar = Pengumuman::orderByDesc('tanggal')->orderByDesc('id')->paginate(10);

        return view('admin.pengumuman', compact('daftar'));
    }

    public function create()
    {
        return view('admin.form-pengumuman', ['pengumuman' => null]);
    }

    public function store(Request $request)
    {
       Pengumuman::create($this->validasi($request) + ['admin_id' => $request->user()->id]);

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dibuat.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.form-pengumuman', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $pengumuman->update($this->validasi($request));

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'judul'   => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'isi'     => ['required', 'string', 'max:3000'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'date'     => ':attribute tidak valid.',
        ], [
            'judul'   => 'Judul',
            'tanggal' => 'Tanggal',
            'isi'     => 'Isi pengumuman',
        ]);
    }
}