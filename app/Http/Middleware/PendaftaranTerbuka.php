<?php

namespace App\Http\Middleware;

use App\Models\BukaTutupPendaftaran;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PendaftaranTerbuka
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! BukaTutupPendaftaran::ambil()->terbuka()) {
            return redirect()->route('formulir.panduan');
        }

        return $next($request);
    }
}