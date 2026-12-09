<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;

class PengumumanController extends Controller
{
    public function index()
    {
        $daftar = Pengumuman::orderByDesc('tanggal')->orderByDesc('id')->paginate(10);

        return view('user.pengumuman', compact('daftar'));
    }
}