<?php

namespace App\Http\Controllers;

use App\Models\BukaTutupPendaftaran;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Admin langsung diarahkan ke halaman admin
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $terakhir = auth()->user()->pendaftaran()->latest('id')->first();
        $tahap = $terakhir?->status ?? 'belum';

        $pengumuman = Pengumuman::orderByDesc('tanggal')->take(5)->get();

        // pendaftaran yang statusnya berubah dan belum dilihat orang tua
        $notif = auth()->user()->pendaftaran()->where('notif_dibaca', false)->latest('id')->get();

        $bukaTutup = BukaTutupPendaftaran::ambil();
        $keadaan   = $bukaTutup->keadaan();

        return view('user.dashboard', compact('tahap', 'pengumuman', 'notif', 'bukaTutup', 'keadaan'));
    }

    public function tandaiDibaca(Request $request)
    {
        $request->validate([
            'ids'   => ['array'],
            'ids.*' => ['integer'],
        ]);

        auth()->user()->pendaftaran()
            ->whereIn('id', $request->input('ids', []))
            ->update(['notif_dibaca' => true]);

        return response()->noContent();
    }
}