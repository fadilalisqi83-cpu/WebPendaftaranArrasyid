@extends('layouts.layoutuser')

@section('title', 'Histori Pendaftaran')
@section('page_title', 'Histori')

@push('styles')
<style>
    /* ===== Khusus halaman histori ===== */
    .histori-wrap { width: 100%; max-width: 860px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }

    .histori-header h2 { font-size: 28px; font-weight: 800; color: var(--ink); }
    .histori-header p { margin-top: 8px; font-size: 15px; line-height: 1.6; color: var(--muted); }

    /* Badge status */
    .badge { display: inline-block; white-space: nowrap; padding: 5px 13px; border-radius: 99px; font-size: 13px; font-weight: 700; }
    .badge-warning { background: var(--gold-tint); color: #8A5A00; }
    .badge-success { background: #DCF5E6; color: #17653B; }
    .badge-danger  { background: #FDE4E1; color: #9B2C20; }

    /* Kartu pendaftaran */
    .h-card {
        background: var(--white); border: 1px solid var(--line); border-radius: 16px;
        padding: 20px 22px; box-shadow: 0 1px 2px rgba(58, 36, 21, 0.04);
    }
    .h-main { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
    .h-avatar {
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 44px; height: 44px; border-radius: 50%;
        background: linear-gradient(135deg, var(--gold-soft), var(--gold));
        color: var(--brown); font-weight: 800; font-size: 17px;
    }
    .h-info { flex: 1; min-width: 180px; }
    .h-name { font-size: 17px; font-weight: 800; color: var(--ink); }
    .h-meta { margin-top: 3px; display: flex; flex-wrap: wrap; gap: 4px 16px; font-size: 13px; color: var(--muted); }

    /* Keterangan dari admin */
    .h-note { margin-top: 16px; padding: 14px 16px; border-radius: 12px; font-size: 14px; line-height: 1.6; border: 1px solid; }
    .h-note strong { display: block; margin-bottom: 2px; font-size: 14px; }
    .h-note-danger  { background: #FEF1EF; border-color: #F6CBC5; color: #9B2C20; }
    .h-note-success { background: #EAF8EF; border-color: #BFE8CF; color: #17653B; }

    /* Tombol detail */
    .h-toggle {
        display: inline-flex; align-items: center; gap: 6px;
        margin-top: 16px; padding: 6px 2px;
        font-size: 14px; font-weight: 700; color: var(--brown);
    }
    .h-toggle:hover { color: var(--ink); text-decoration: underline; }
    .h-toggle:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; border-radius: 6px; }
    .h-toggle svg { width: 16px; height: 16px; stroke: currentColor; stroke-width: 2.2; fill: none; stroke-linecap: round; stroke-linejoin: round; transition: transform .2s; }
    .h-toggle svg.rot { transform: rotate(180deg); }

    /* Detail */
    .h-detail { margin-top: 12px; padding-top: 18px; border-top: 1px solid var(--line-soft); }
    .detail-title { margin-bottom: 12px; font-size: 13px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--muted); }
    .detail-grid { display: grid; gap: 14px 24px; }
    @media (min-width: 640px) { .detail-grid { grid-template-columns: repeat(2, 1fr); } }
    .detail-grid dt { font-size: 13px; color: var(--muted); }
    .detail-grid dd { margin-top: 2px; font-size: 15px; font-weight: 600; color: var(--ink); word-break: break-word; }
    .h-detail .detail-title + .detail-grid + .detail-title { margin-top: 22px; }

    .file-ok   { color: #17653B; }
    .file-none { color: var(--muted); font-weight: 500; }

    /* Kosong */
    .empty {
        text-align: center; background: var(--white); border: 1px dashed #E6D3A3; border-radius: 16px;
        padding: 40px 24px;
    }
    .empty-icon {
        display: flex; align-items: center; justify-content: center;
        width: 56px; height: 56px; margin: 0 auto 14px; border-radius: 50%;
        background: var(--gold-tint); color: var(--brown);
    }
    .empty-icon svg { width: 26px; height: 26px; stroke: currentColor; stroke-width: 1.8; fill: none; stroke-linecap: round; stroke-linejoin: round; }
    .empty h3 { font-size: 18px; font-weight: 800; color: var(--ink); }
    .empty p { margin: 6px 0 20px; font-size: 14px; line-height: 1.6; color: var(--muted); }

    .h-actions { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px 16px; margin-top: 16px; }
    .h-actions .h-toggle { margin-top: 0; }
    .h-edit {
        padding: 8px 16px; border: 1.5px solid var(--brown); border-radius: 10px;
        font-size: 14px; font-weight: 700; color: var(--brown);
        transition: background-color .2s;
    }
    .h-edit:hover { background: var(--gold-wash); }

    .h-alert {
        background: #EAF8EF; border: 1px solid #BFE8CF; color: #17653B;
        border-radius: 14px; padding: 16px 20px; font-size: 14px; line-height: 1.6;
    }
    .h-alert strong { display: block; font-size: 15px; }

    .h-links { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }

    .badge-fix { background: #FFE6CC; color: #8A4300; }
.h-note-fix { background: #FFF1E2; border-color: #F5C48E; color: #8A4300; }
</style>
@endpush

@section('content')
<div class="histori-wrap">

    <div class="histori-header">
        <h2>Histori Pendaftaran</h2>
        <p>
            @if ($daftar->count())
                {{ $daftar->count() }} pendaftaran dari akun ini. Yang terbaru ada di paling atas.
            @else
                Daftar anak yang sudah didaftarkan dari akun ini akan muncul di sini.
            @endif
        </p>
    </div>

    @if (session('success'))
    <div class="h-alert" role="status">
        <strong>Perbaikan terkirim</strong>
        {{ session('success') }}
    </div>
    @endif

    @php
        $statusInfo = [
            'menunggu' => ['Menunggu verifikasi', 'badge-warning'],
            'diterima' => ['Diterima',            'badge-success'],
            'ditolak'  => ['Ditolak',             'badge-danger'],
            'perlu_perbaikan' => ['Perlu diperbaiki', 'badge-fix'],
            'sudah_diperbaiki' => ['Menunggu verifikasi', 'badge-warning'],
        ];
    @endphp

    @forelse ($daftar as $item)
        @php
            [$label, $kelas] = $statusInfo[$item->status] ?? ['Menunggu verifikasi', 'badge-warning'];
            $nama     = $item->nama_lengkap ?: 'Data belum lengkap';
            $inisial  = mb_strtoupper(mb_substr($nama, 0, 1));
            $nikSamar = $item->nik ? '•••• •••• •••• ' . substr($item->nik, -4) : '-';

            $detail = [
                ['NIK',           $item->nik ?: '-'],
                ['Jenis kelamin', $item->jenis_kelamin ?: '-'],
                ['Tempat lahir',  $item->tempat_lahir ?: '-'],
                ['Tanggal lahir', $item->tanggal_lahir?->translatedFormat('d F Y') ?? '-'],
                ['Nama ayah',     $item->nama_ayah ?: '-'],
                ['Nama ibu',      $item->nama_ibu ?: '-'],
                ['Nomor HP',      $item->no_hp ?: '-'],
            ];
            $berkas = [
                ['Kartu Keluarga', $item->berkas_kk],
                ['Akta kelahiran', $item->berkas_akta],
                ['Pas foto',       $item->berkas_foto],
            ];
        @endphp

        <article class="h-card" x-data="{ open: false }">
            <div class="h-main">
                <div class="h-avatar">{{ $inisial }}</div>
                <div class="h-info">
                    <h3 class="h-name">{{ $nama }}</h3>
                    <p class="h-meta">
                        <span>NIK {{ $nikSamar }}</span>
                        <span>Dikirim {{ $item->created_at->translatedFormat('d M Y') }}</span>
                    </p>
                </div>
                <span class="badge {{ $kelas }}">{{ $label }}</span>
            </div>

           @if ($item->status === 'ditolak')
                <div class="h-note h-note-danger">
                    <strong>Alasan penolakan</strong>
                    {!! nl2br(e($item->catatan_admin ?: 'Silakan hubungi panitia untuk keterangan lebih lanjut.')) !!}
                </div>
            @elseif ($item->status === 'perlu_perbaikan')
                <div class="h-note h-note-fix">
                    <strong>Yang perlu diperbaiki</strong>
                    {!! nl2br(e($item->catatan_admin ?: 'Silakan periksa kembali data dan berkas Ananda.')) !!}
                </div>
            @elseif ($item->status === 'diterima')
                <div class="h-note h-note-success">
                    <strong>Informasi daftar ulang</strong>
                    {!! nl2br(e($item->catatan_admin ?: 'Silakan lanjutkan dengan daftar ulang ke sekolah sesuai jadwal dari panitia.')) !!}
                </div>
            @endif
                <div class="h-actions">
            <button type="button" class="h-toggle" @click="open = !open" :aria-expanded="open">
                <span x-text="open ? 'Sembunyikan detail' : 'Lihat detail'">Lihat detail</span>
                <svg viewBox="0 0 24 24" :class="{ 'rot': open }"><path d="M6 9l6 6 6-6"/></svg>
            </button>

            <div class="h-links">
                @if ($item->status === 'diterima')
                    <a href="{{ route('bukti.tampil', $item) }}" class="h-edit">Lihat bukti</a>
                @endif
                @if ($item->status !== 'ditolak')
                    <a href="{{ route('formulir.perbaiki', $item) }}" class="h-edit">Perbaiki formulir</a>
                @endif
            </div>
        </div>

            <div class="h-detail" x-show="open" x-cloak x-transition.opacity>
                <p class="detail-title">Data yang diisi</p>
                <dl class="detail-grid">
                    @foreach ($detail as [$k, $v])
                        <div>
                            <dt>{{ $k }}</dt>
                            <dd>{{ $v }}</dd>
                        </div>
                    @endforeach
                </dl>

                <p class="detail-title">Berkas</p>
                <dl class="detail-grid">
                    @foreach ($berkas as [$k, $v])
                        <div>
                            <dt>{{ $k }}</dt>
                            <dd>
                                @if ($v)
                                    <span class="file-ok">&#10003; Sudah diunggah</span>
                                @else
                                    <span class="file-none">Belum ada</span>
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </article>
    @empty
        <div class="empty">
            <div class="empty-icon">
                <svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8M3 3v5h5M12 7v5l4 2"/></svg>
            </div>
            <h3>Belum ada pendaftaran</h3>
            <p>Setelah formulir dikirim, hasilnya akan tercatat di halaman ini.</p>
            <a href="{{ route('formulir.panduan') }}" class="btn-primary">Mulai mendaftar</a>
        </div>
    @endforelse

</div>
@endsection