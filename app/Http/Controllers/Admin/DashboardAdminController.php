<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BukaTutupPendaftaran;
use App\Models\Pendaftaran;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $jumlah = [
            'total'            => Pendaftaran::count(),
            'menunggu'         => Pendaftaran::where('status', 'menunggu')->count(),
            'sudah_diperbaiki' => Pendaftaran::where('status', 'sudah_diperbaiki')->count(),
            'perlu_perbaikan'  => Pendaftaran::where('status', 'perlu_perbaikan')->count(),
            'diterima'         => Pendaftaran::where('status', 'diterima')->count(),
            'ditolak'          => Pendaftaran::where('status', 'ditolak')->count(),
        ];

        // 5 pendaftaran yang paling lama menunggu diperiksa (baru mendaftar + sudah diperbaiki)
        $perluDiperiksa = Pendaftaran::whereIn('status', ['menunggu', 'sudah_diperbaiki'])
            ->oldest('id')->take(5)->get();

        $bukaTutup = BukaTutupPendaftaran::ambil();
        $keadaan   = $bukaTutup->keadaan();
        $terisi    = $bukaTutup->terisi();

        return view('admin.dashboard-admin', compact('jumlah', 'perluDiperiksa', 'bukaTutup', 'keadaan', 'terisi'));
    }
}