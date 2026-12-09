@extends('layouts.layoutuser')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@push('styles')
<style>
    /* ===== Khusus halaman dashboard ===== */

    /* Pesan berhasil */
    .alert-success {
        display: flex; align-items: flex-start; gap: 14px;
        background: #EAF8EF; border: 1px solid #BFE8CF; color: #17653B;
        border-radius: 14px; padding: 16px 20px; font-size: 14px; line-height: 1.6;
        <a href="{{ route('histori.index') }}" class="alert-link">Lihat di histori pendaftaran</a>
    }
    .alert-success .icon {
        flex-shrink: 0; width: 32px; height: 32px; border-radius: 50%;
        background: #CBEFD9; display: flex; align-items: center; justify-content: center;
    }
    .alert-success .icon svg { width: 18px; height: 18px; stroke: currentColor; stroke-width: 2.5; fill: none; stroke-linecap: round; stroke-linejoin: round; }
    .alert-success strong { display: block; font-size: 15px; }
    .alert-success .alert-link { display: block; margin-top: 4px; font-weight: 700; text-decoration: underline; }

    /* Kartu sapaan */
    .welcome-card {
        position: relative; overflow: hidden;
        background: linear-gradient(135deg, var(--gold-soft) 0%, var(--gold) 100%);
        color: var(--ink);
        padding: 28px 32px; border-radius: 20px;
        box-shadow: 0 10px 24px -12px rgba(247, 185, 43, 0.6);
    }
    .welcome-card::after {              /* lingkaran dekoratif halus */
        content: ""; position: absolute; right: -60px; top: -60px;
        width: 180px; height: 180px; border-radius: 50%;
        background: rgba(255, 255, 255, 0.28);
        pointer-events: none;
    }
    .welcome-card > * { position: relative; z-index: 1; }
    .welcome-subtitle { font-size: 14px; color: rgba(58, 36, 21, 0.72); }
    .welcome-title { font-size: 28px; font-weight: 800; margin-top: 4px; }
    .welcome-desc { font-size: 14px; color: rgba(58, 36, 21, 0.82); margin-top: 8px; max-width: 600px; line-height: 1.6; }
    .welcome-card .btn-primary { margin-top: 28px; }

    /* Tahapan (3 langkah) */
    .steps-container { display: grid; gap: 16px; margin-top: 28px; max-width: 720px; }
    @media (min-width: 640px) { .steps-container { grid-template-columns: repeat(3, 1fr); } }

    .step-item { display: flex; align-items: center; gap: 12px; position: relative; }
    @media (min-width: 640px) {
        .step-item { display: block; }
        /* garis penghubung antar langkah */
        .step-item:not(:last-child)::after {
            content: ""; position: absolute; top: 15px; left: 42px; right: -8px;
            height: 2px; border-radius: 2px; background: rgba(58, 36, 21, 0.18);
        }
        .step-item.is-done:not(:last-child)::after { background: var(--brown); }
    }

    .step-circle {
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        height: 32px; width: 32px; border-radius: 50%;
        font-size: 14px; font-weight: 700;
    }
    .step-circle.done   { background-color: var(--white); color: var(--brown); }
    .step-circle.active { background-color: var(--white); border: 2px solid var(--brown); color: var(--brown); }
    .step-circle.wait   { border: 1px solid rgba(58, 36, 21, 0.28); color: rgba(58, 36, 21, 0.5); }

    .step-label { font-size: 14px; font-weight: 600; }
    .step-label.wait { color: rgba(58, 36, 21, 0.5); }
    @media (min-width: 640px) { .step-label { margin-top: 8px; display: block; } }

    /* Bagian bawah: pengumuman + batas pendaftaran */
    .bottom-grid { display: grid; gap: 24px; align-items: start; }
    @media (min-width: 1024px) { .bottom-grid { grid-template-columns: 2fr 1fr; } }

    .summary-card {
        background-color: var(--white); padding: 20px;
        border: 1px solid var(--line); border-radius: 14px;
        box-shadow: 0 1px 2px rgba(58, 36, 21, 0.04);
    }
    .summary-label { font-size: 14px; color: var(--muted); font-weight: 500; }
    .summary-value { font-size: 26px; font-weight: 800; margin-top: 6px; color: var(--ink); }

    /* Pengumuman */
    .list-item { padding: 16px 20px 16px 17px; border-top: 1px solid var(--line-soft); border-left: 3px solid var(--gold); font-size: 14px; }
    .list-item:first-child { border-top: none; }
    .list-title { font-weight: 600; color: var(--ink); }
    .list-date { font-size: 13px; color: var(--muted); margin-top: 4px; }

    /* ===== Popup notifikasi ===== */
.notif-overlay {
    position: fixed; inset: 0; z-index: 100;
    display: flex; align-items: center; justify-content: center;
    padding: 16px; overflow-y: auto;
    background: rgba(58, 36, 21, 0.6); backdrop-filter: blur(3px);
}
.notif-box {
    position: relative; width: 100%; max-width: 480px;
    max-height: calc(100vh - 32px); overflow-y: auto;
    background: var(--white); border-radius: 20px; padding: 28px 24px 24px;
    box-shadow: 0 24px 48px -12px rgba(58, 36, 21, 0.35);
}
.notif-close {
    position: absolute; top: 12px; right: 12px;
    width: 34px; height: 34px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    background: var(--line-soft); color: var(--muted); font-size: 22px; line-height: 1;
}
.notif-close:hover { background: var(--line); color: var(--ink); }
.notif-title { padding-right: 36px; font-size: 20px; font-weight: 800; color: var(--ink); }
.notif-sub { margin-top: 4px; font-size: 14px; color: var(--muted); }
.notif-list { display: flex; flex-direction: column; gap: 12px; margin: 20px 0 22px; }

.notif-item { display: flex; gap: 14px; padding: 16px; border-radius: 14px; border: 1.5px solid; }
.notif-icon { flex-shrink: 0; width: 42px; height: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.notif-icon svg { width: 22px; height: 22px; stroke: currentColor; stroke-width: 2.4; fill: none; stroke-linecap: round; stroke-linejoin: round; }
.notif-body h4 { font-size: 16px; font-weight: 800; line-height: 1.35; }
.notif-body p { margin-top: 4px; font-size: 14px; line-height: 1.6; }
.notif-link {
    display: inline-block; margin-top: 10px; padding: 8px 16px; border-radius: 10px;
    background: #E5382D; color: #fff; font-size: 14px; font-weight: 700;
}
.notif-link:hover { background: #C62E24; }

.notif-diterima { background: #DDF3E6; border-color: #1FA463; color: #0F5C34; }
.notif-diterima .notif-icon { background: #1FA463; color: #fff; }
.notif-menunggu { background: var(--gold-tint); border-color: var(--gold); color: #6B4A00; }
.notif-menunggu .notif-icon { background: var(--gold); color: var(--brown); }
.notif-ditolak  { background: #FDE2DF; border-color: #E5382D; color: #9B1C14; }
.notif-ditolak .notif-icon { background: #E5382D; color: #fff; }
.notif-box .btn-primary { display: block; width: 100%; text-align: center; }

.closed-note {
    display: inline-block; margin-top: 28px; padding: 11px 18px;
    background: rgba(255, 255, 255, 0.55); border-radius: 10px;
    font-size: 14px; font-weight: 700; color: var(--ink);}

.notif-link-ok { background: #1FA463; }
.notif-link-ok:hover { background: #17874F; }

.notif-fix { background: #FFEDD8; border-color: #F08A24; color: #7A3B00; }
.notif-fix .notif-icon { background: #F08A24; color: #fff; }
.notif-link-fix { background: #E8751A; }
.notif-link-fix:hover { background: #C9620F; }
</style>
@endpush

@section('content')

    @if (session('success'))
        <div class="alert-success" role="status">
            <div class="icon"><svg viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></div>
            <div>
                <strong>Formulir berhasil dikirim</strong>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <!-- Sapaan + Langkah -->
    <section class="welcome-card">
        <p class="welcome-subtitle">Halo, Ayah/Bunda</p>
        <h2 class="welcome-title">{{ Auth::user()->name }}</h2>
        <p class="welcome-desc">Untuk melakukan pendaftaran mohon perhatikan langkah-langkah dibawah ini.</p>

        @php
            // $tahap dikirim dari DashboardController: belum | menunggu | diterima | ditolak
            $namaLangkah = ['Isi formulir', 'Menunggu Verifikasi', 'Daftar Ulang'];

            $statusLangkah = [
                'belum'    => ['aktif',   'menunggu', 'menunggu'],
                'menunggu' => ['selesai', 'aktif',    'menunggu'],
                'diterima' => ['selesai', 'selesai',  'aktif'],
                'ditolak'  => ['aktif',   'menunggu', 'menunggu'],
                'perlu_perbaikan' => ['aktif', 'menunggu', 'menunggu'],
                'sudah_diperbaiki' => ['selesai', 'aktif', 'menunggu'],
            ];
            $urutan = $statusLangkah[$tahap] ?? $statusLangkah['belum'];
        @endphp

        <ol class="steps-container">
            @foreach ($namaLangkah as $i => $label)
                @php $status = $urutan[$i]; @endphp
                <li class="step-item {{ $status === 'selesai' ? 'is-done' : '' }}">
                    <span class="step-circle {{ $status === 'selesai' ? 'done' : ($status === 'aktif' ? 'active' : 'wait') }}">
                        @if ($status === 'selesai') ✓ @else {{ $i + 1 }} @endif
                    </span>
                    <span class="step-label {{ $status === 'menunggu' ? 'wait' : '' }}">{{ $label }}</span>
                </li>
            @endforeach
        </ol>

        @if ($keadaan === 'dibuka')
            <a href="{{ route('formulir.panduan') }}" class="btn-primary">
                {{ $tahap === 'belum' ? 'Isi formulir sekarang' : 'Daftarkan anak lainnya' }}
            </a>
        @else
            <p class="closed-note">{{ $keadaan === 'penuh' ? 'Kuota pendaftaran sudah penuh.' : 'Pendaftaran sedang ditutup.' }}</p>
        @endif
    </section>

    <!-- Pengumuman + Batas pendaftaran -->
    <div class="bottom-grid">
        <section class="panel-box">
            <div class="panel-header"><h3 class="panel-title">Pengumuman</h3></div>
            <ul>
                @forelse ($pengumuman as $item)
                    <li class="list-item">
                        <p class="list-title">{{ $item->judul }}</p>
                        <p class="list-date">{{ $item->tanggal->translatedFormat('d M Y') }}</p>
                    </li>
                @empty
                    <li class="list-item">
                        <p class="list-date">Belum ada pengumuman.</p>
                    </li>
                @endforelse
            </ul>
        </section>

        <section class="summary-card">
            <p class="summary-label">Batas pendaftaran</p>
            <p class="summary-value">
            {{ $keadaan === 'tutup' ? 'Ditutup' : ($bukaTutup->tanggal_tutup?->translatedFormat('d M Y') ?? '-') }}
        </p>
        </section>
    </div>

    @if ($notif->isNotEmpty())
    <div x-data="notifPopup(@js($notif->pluck('id')->all()), '{{ route('notifikasi.dibaca') }}')"
         x-show="tampil" x-cloak x-transition.opacity
         @click.self="tutup()" @keydown.escape.window="tutup()"
         class="notif-overlay" role="dialog" aria-modal="true" aria-labelledby="notif-judul">

        <div class="notif-box">
            <button type="button" class="notif-close" @click="tutup()" aria-label="Tutup">&times;</button>

            <h3 class="notif-title" id="notif-judul">Informasi Pendaftaran</h3>
            <p class="notif-sub">Ada pembaruan untuk pendaftaran Ananda.</p>

            <div class="notif-list">
               @foreach ($notif as $n)
                    @php
                        $nama = $n->nama_lengkap ?: 'Ananda';

                        if ($n->status === 'diterima') {
                            $kelas = 'notif-diterima';
                            $ikon  = 'M5 13l4 4L19 7';
                            $judul = "Selamat, {$nama} diterima!";
                            $isi   = $n->catatan_admin ?: 'Silakan lanjutkan dengan daftar ulang ke sekolah sesuai jadwal dari panitia.';
                        } elseif ($n->status === 'perlu_perbaikan') {
                            $kelas = 'notif-fix';
                            $ikon  = 'M12 20h9M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4z';
                            $judul = "Formulir {$nama} perlu diperbaiki";
                            $isi   = $n->catatan_admin ?: 'Ada data atau berkas yang perlu dilengkapi. Silakan perbaiki formulir.';
                        } elseif ($n->status === 'ditolak') {
                            $kelas = 'notif-ditolak';
                            $ikon  = 'M6 6l12 12M18 6L6 18';
                            $judul = "Mohon maaf, pendaftaran {$nama} tidak dapat diterima";
                            $isi   = $n->catatan_admin ?: 'Silakan hubungi panitia untuk keterangan lebih lanjut.';
                        } else {
                            $kelas = 'notif-menunggu';
                            $ikon  = 'M12 6v6l4 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z';
                            $judul = "Formulir {$nama} sedang diverifikasi";
                            $isi   = 'Panitia sedang memeriksa data dan berkas. Hasilnya akan tampil di dashboard ini.';
                        }
                    @endphp

                    <div class="notif-item {{ $kelas }}">
                        <div class="notif-icon"><svg viewBox="0 0 24 24"><path d="{{ $ikon }}"/></svg></div>
                        <div class="notif-body">
                            <h4>{{ $judul }}</h4>
                            <p>{!! nl2br(e($isi)) !!}</p>

                            @if ($n->status === 'diterima')
                                <a href="{{ route('bukti.tampil', $n) }}" class="notif-link notif-link-ok" @click="tutup()">Lihat bukti pendaftaran</a>
                            @elseif ($n->status === 'perlu_perbaikan')
                                <a href="{{ route('formulir.perbaiki', $n) }}" class="notif-link notif-link-fix" @click="tutup()">Perbaiki formulir</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn-primary" @click="tutup()">Mengerti</button>
        </div>
    </div>

    <script>
        window.notifPopup = function (ids, url) {
            return {
                tampil: true,
                tutup() {
                    if (!this.tampil) return;
                    this.tampil = false;
                    fetch(url, {
                        method: 'POST',
                        keepalive: true,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ ids: ids })
                    });
                }
            };
        };
    </script>
@endif
@endsection