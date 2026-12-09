@extends('layouts.layoutadmin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@push('styles')
<style>
    .admin-wrap { width: 100%; max-width: 1000px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px; }
    .admin-head h2 { font-size: 28px; font-weight: 800; color: var(--ink); }
    .admin-head p { margin-top: 6px; font-size: 15px; color: var(--muted); }

    .stats { display: grid; gap: 16px; }
    @media (min-width: 560px)  { .stats { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .stats { grid-template-columns: repeat(3, 1fr); } }    .stat {
        background: var(--white); border: 1px solid var(--line); border-radius: 14px;
        padding: 20px; box-shadow: 0 1px 2px rgba(58, 36, 21, 0.04);
        border-top: 4px solid var(--line);
    }
    .stat-label { font-size: 14px; font-weight: 500; color: var(--muted); }
    .stat-value { margin-top: 6px; font-size: 32px; font-weight: 800; color: var(--ink); }
    .stat-total   { border-top-color: var(--brown); }
    .stat-wait    { border-top-color: var(--gold); }
    .stat-ok      { border-top-color: #4CAF7A; }
    .stat-no      { border-top-color: #D9644F; }
    .stat-fix { border-top-color: #F08A24; }

    .panel-head-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 20px; border-bottom: 1px solid var(--line); }
    .panel-head-row h3 { font-size: 16px; font-weight: 700; color: var(--ink); }
    .link-all { font-size: 14px; font-weight: 700; color: var(--brown); text-decoration: underline; }

    .wait-item { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 20px; border-top: 1px solid var(--line-soft); }
    .wait-item:first-of-type { border-top: none; }
    .wait-name { font-size: 15px; font-weight: 700; color: var(--ink); }
    .wait-meta { margin-top: 2px; font-size: 13px; color: var(--muted); }
    .btn-check {
        padding: 7px 16px; border: 1.5px solid var(--brown); border-radius: 10px;
        font-size: 14px; font-weight: 700; color: var(--brown); white-space: nowrap;
    }
    .btn-check:hover { background: var(--gold-wash); }
    .wait-empty { padding: 28px 20px; text-align: center; font-size: 14px; color: var(--muted); }


    .ok-box {
    background: #EAF8EF; border: 1px solid #BFE8CF; color: #17653B;
    border-radius: 14px; padding: 14px 18px; font-size: 14px; line-height: 1.6;
}

.bt-card { padding: 22px 24px; }
.bt-top { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 12px; }
.bt-title { font-size: 17px; font-weight: 800; color: var(--ink); }
.bt-info { margin-top: 4px; font-size: 14px; line-height: 1.6; color: var(--muted); max-width: 560px; }
.bt-info strong { color: var(--ink); }
.bt-badge { padding: 6px 14px; border-radius: 99px; font-size: 13px; font-weight: 700; white-space: nowrap; }
.st-dibuka { background: #DCF5E6; color: #17653B; }
.st-penuh  { background: var(--gold-tint); color: #8A5A00; }
.st-tutup  { background: #FDE4E1; color: #9B2C20; }

.bt-form { margin-top: 18px; padding-top: 18px; border-top: 1px solid var(--line-soft); }
.bt-fields { display: grid; gap: 16px; }
@media (min-width: 640px) { .bt-fields { grid-template-columns: repeat(2, 1fr); } }
.bt-field label { display: block; margin-bottom: 7px; font-size: 14px; font-weight: 600; color: var(--ink); }
.bt-field input {
    width: 100%; padding: 11px 14px; font: inherit; font-size: 15px; color: var(--text);
    background: var(--white); border: 1.5px solid var(--line); border-radius: 10px;
}
.bt-field input:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(247, 185, 43, 0.25); }
.bt-hint { margin-top: 6px; font-size: 13px; color: var(--muted); }
.bt-err { margin-top: 6px; font-size: 13px; font-weight: 500; color: #B3382A; }

.bt-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 18px; margin-top: 18px; }
.btn-stop { padding: 11px 22px; border: 1.5px solid #B3382A; border-radius: 10px; font-size: 14px; font-weight: 700; color: #B3382A; }
.btn-stop:hover { background: #FEF1EF; }
.btn-ghost { font-size: 14px; font-weight: 700; color: var(--muted); text-decoration: underline; }
.btn-ghost:hover { color: var(--ink); }

a.stat { display: block; transition: transform .2s, box-shadow .2s; }
a.stat:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -12px rgba(58, 36, 21, 0.3); }
.stat-new { border-top-color: #3B82F6; }
.stat-fix { border-top-color: #F08A24; }

.tag { display: inline-block; margin-left: 8px; padding: 2px 10px; border-radius: 99px; font-size: 13px; font-weight: 700; vertical-align: middle; }
.tag-new  { background: #DCEBFF; color: #1B4F9C; }
.tag-wait { background: var(--gold-tint); color: #8A5A00; }
</style>
@endpush

@section('content')
<div class="admin-wrap">

    <div class="admin-head">
        <h2>Dashboard</h2>
        <p>Ringkasan pendaftaran yang masuk.</p>
    </div>

    @if (session('success'))
    <div class="ok-box" role="status">{{ session('success') }}</div>
@endif

@php
    $labelKeadaan = ['dibuka' => 'Pendaftaran dibuka', 'penuh' => 'Kuota penuh', 'tutup' => 'Pendaftaran ditutup'][$keadaan];
@endphp

<section class="panel-box bt-card">
    <div class="bt-top">
        <div>
            <h3 class="bt-title">Buka/Tutup Pendaftaran</h3>
            <p class="bt-info">
                @if ($keadaan === 'dibuka')
                    Terbuka sampai <strong>{{ $bukaTutup->tanggal_tutup?->translatedFormat('d F Y') }}</strong>.
                    Terisi {{ $terisi }} dari {{ $bukaTutup->kuota }} kursi.
                @elseif ($keadaan === 'penuh')
                    Kuota terpenuhi ({{ $terisi }} dari {{ $bukaTutup->kuota }}). Pendaftaran baru ditutup sampai kuota dinaikkan.
                @elseif (! $bukaTutup->buka)
                    Belum dibuka atau ditutup manual. Terisi {{ $terisi }} dari {{ $bukaTutup->kuota }} kursi.
                @else
                    Ditutup otomatis karena melewati tanggal tutup. Terisi {{ $terisi }} dari {{ $bukaTutup->kuota }} kursi.
                @endif
            </p>
        </div>
        <span class="bt-badge st-{{ $keadaan }}">{{ $labelKeadaan }}</span>
    </div>

    <form method="POST" action="{{ route('admin.bukatutup.simpan') }}" class="bt-form" novalidate>
        @csrf

        <div class="bt-fields">
            <div class="bt-field">
                <label for="tanggal_tutup">Tanggal tutup</label>
                <input type="date" id="tanggal_tutup" name="tanggal_tutup"
                       value="{{ old('tanggal_tutup', $bukaTutup->tanggal_tutup?->format('Y-d-m')) }}"
                       min="{{ now()->toDateString() }}">
                @error('tanggal_tutup')
                    <p class="bt-err">{{ $message }}</p>
                @else
                    <p class="bt-hint">Pendaftaran tetap terbuka sampai akhir hari pada tanggal ini.</p>
                @enderror
            </div>

            <div class="bt-field">
                <label for="kuota">Kuota (jumlah anak)</label>
                <input type="number" id="kuota" name="kuota" min="1" max="1000"
                       value="{{ old('kuota', $bukaTutup->kuota) }}">
                @error('kuota')
                    <p class="bt-err">{{ $message }}</p>
                @else
                    <p class="bt-hint">Yang ditolak tidak memakai kursi.</p>
                @enderror
            </div>
        </div>

        <div class="bt-actions">
            @if ($keadaan !== 'tutup')
                <button type="submit" name="aksi" value="simpan" class="btn-primary">Simpan perubahan</button>
                <button type="submit" name="aksi" value="tutup" class="btn-stop"
                        onclick="return confirm('Tutup pendaftaran sekarang?')">Tutup sekarang</button>
            @else
                <button type="submit" name="aksi" value="buka" class="btn-primary">Buka pendaftaran</button>
                <button type="submit" name="aksi" value="simpan" class="btn-ghost">Simpan tanpa membuka</button>
            @endif
        </div>
    </form>
</section>

    <section class="stats">
        <a href="{{ route('admin.pendaftar.index') }}" class="stat stat-total">
            <p class="stat-label">Total pendaftar</p>
            <p class="stat-value">{{ $jumlah['total'] }}</p>
        </a>
        <a href="{{ route('admin.pendaftar.index', ['status' => 'menunggu']) }}" class="stat stat-wait">
            <p class="stat-label">Menunggu verifikasi</p>
            <p class="stat-value">{{ $jumlah['menunggu'] }}</p>
        </a>
        <a href="{{ route('admin.pendaftar.index', ['status' => 'sudah_diperbaiki']) }}" class="stat stat-new">
            <p class="stat-label">Sudah diperbaiki</p>
            <p class="stat-value">{{ $jumlah['sudah_diperbaiki'] }}</p>
        </a>
        <a href="{{ route('admin.pendaftar.index', ['status' => 'perlu_perbaikan']) }}" class="stat stat-fix">
            <p class="stat-label">Perlu diperbaiki</p>
            <p class="stat-value">{{ $jumlah['perlu_perbaikan'] }}</p>
        </a>
        <a href="{{ route('admin.pendaftar.index', ['status' => 'diterima']) }}" class="stat stat-ok">
            <p class="stat-label">Diterima</p>
            <p class="stat-value">{{ $jumlah['diterima'] }}</p>
        </a>
        <a href="{{ route('admin.pendaftar.index', ['status' => 'ditolak']) }}" class="stat stat-no">
            <p class="stat-label">Ditolak</p>
            <p class="stat-value">{{ $jumlah['ditolak'] }}</p>
        </a>
    </section>

    <section class="panel-box">
        <div class="panel-head-row">
            <h3>Perlu diperiksa</h3>
            <a href="{{ route('admin.pendaftar.index') }}" class="link-all">Lihat semua pendaftar</a>
        </div>

       @forelse ($perluDiperiksa as $item)
        <div class="wait-item">
            <div>
                <p class="wait-name">
                    {{ $item->nama_lengkap ?: 'Data belum lengkap' }}
                    @if ($item->status === 'sudah_diperbaiki')
                        <span class="tag tag-new">Sudah diperbaiki</span>
                    @else
                        <span class="tag tag-wait">Baru mendaftar</span>
                    @endif
                </p>
                <p class="wait-meta">NIK {{ $item->nik ?: '-' }} &middot; Dikirim {{ $item->created_at->translatedFormat('d M Y') }}</p>
            </div>
            <a href="{{ route('admin.pendaftar.show', $item) }}" class="btn-check">Periksa</a>
        </div>
    @empty
        <p class="wait-empty">Tidak ada pendaftaran yang menunggu. Semua sudah diperiksa.</p>
    @endforelse
    </section>

</div>
@endsection 