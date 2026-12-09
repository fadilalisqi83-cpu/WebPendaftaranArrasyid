<?php

namespace App\Http\Controllers;

class HistoriController extends Controller
{
    public function index()
    {
        $daftar = auth()->user()->pendaftaran()->latest('id')->get();

        return view('user.histori', compact('daftar'));
    }
}