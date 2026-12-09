<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Barryvdh\DomPDF\Facade\Pdf;

class BuktiPendaftaranController extends Controller
{
    /** Pratinjau di layar */
    public function tampil(Pendaftaran $pendaftaran)
    {
        $this->periksa($pendaftaran);

        $logo = $this->logoPath();

        return view('user.bukti-pendaftaran', [
            'p'    => $pendaftaran,
            'logo' => $logo ? asset('images/' . basename($logo)) : null,
        ]);
    }

    /** Unduh PDF */
    public function unduh(Pendaftaran $pendaftaran)
    {
        $this->periksa($pendaftaran);

        $pdf = Pdf::loadView('user.bukti-pendaftaran-pdf', [
            'p'    => $pendaftaran,
            'logo' => $this->logoDataUri(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Bukti-Pendaftaran-' . $pendaftaran->nomor_pendaftaran . '.pdf');
    }

    /** Hanya pemilik, dan hanya yang sudah diterima */
    private function periksa(Pendaftaran $pendaftaran): void
    {
        abort_unless($pendaftaran->user_id === auth()->id(), 403);
        abort_unless($pendaftaran->status === 'diterima', 403);
    }

    /** Logo opsional: public/images/logo-sekolah.png (atau .jpg / .jpeg) */
    private function logoPath(): ?string
    {
        foreach (['png', 'jpg', 'jpeg'] as $ext) {
            $path = public_path("images/logo-sekolah.$ext");
            if (file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    private function logoDataUri(): ?string
    {
        $path = $this->logoPath();
        if (! $path) {
            return null;
        }

        $mime = strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'png' ? 'image/png' : 'image/jpeg';

        return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
    }
}