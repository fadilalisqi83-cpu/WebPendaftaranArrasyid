@extends('layouts.layoutadmin')

@section('title', 'Data Pendaftar')
@section('page_title', 'Data Pendaftar')

@push('styles')
<style>
    .admin-wrap { width: 100%; max-width: 1000px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }
    .admin-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; }
    .admin-head h2 { font-size: 28px; font-weight: 800; color: var(--ink); }
    .admin-head p { margin-top: 6px; font-size: 15px; color: var(--muted); }

    .search { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .search input[type="text"] {
        width: 240px; max-width: 100%; padding: 11px 14px;
        font: inherit; font-size: 14px; background: var(--white);
        border: 1.5px solid var(--line); border-radius: 10px;
    }
    .search input[type="text"]:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(247, 185, 43, 0.25); }
    .search .btn-primary { padding: 11px 20px; }
    .search-reset { font-size: 14px; font-weight: 600; color: var(--muted); }

    /* Tombol saring status */
    .tabs { display: flex; flex-wrap: wrap; gap: 8px; }
    .tab {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 8px 14px; border-radius: 99px;
        background: var(--white); border: 1.5px solid var(--line);
        font-size: 14px; font-weight: 600; color: var(--muted);
        transition: border-color .2s, background-color .2s;
    }
    .tab:hover { border-color: var(--gold); color: var(--ink); }
    .tab span { min-width: 22px; padding: 1px 7px; border-radius: 99px; background: var(--line-soft); font-size: 12px; font-weight: 700; text-align: center; }
    .tab.on { background: var(--brown); border-color: var(--brown); color: var(--white); }
    .tab.on span { background: rgba(255, 255, 255, 0.22); color: var(--white); }

    .table-scroll { overflow-x: auto; }
    .tbl { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px; }
    .tbl th { padding: 12px 18px; font-size: 13px; font-weight: 700; color: var(--muted); background: var(--gold-wash); white-space: nowrap; }
    .tbl td { padding: 14px 18px; border-top: 1px solid var(--line-soft); white-space: nowrap; }
    .tbl tbody tr:hover { background: var(--gold-wash); }
    .tbl .strong { font-weight: 700; color: var(--ink); }
    .tbl .empty-row { text-align: center; color: var(--muted); padding: 32px 18px; white-space: normal; }
    .link-detail { font-weight: 700; color: var(--brown); text-decoration: underline; }

    .badge { display: inline-block; white-space: nowrap; padding: 5px 13px; border-radius: 99px; font-size: 13px; font-weight: 700; }
    .badge-warning { background: var(--gold-tint); color: #8A5A00; }
    .badge-blue    { background: #DCEBFF; color: #1B4F9C; }
    .badge-fix     { background: #FFE6CC; color: #8A4300; }
    .badge-success { background: #DCF5E6; color: #17653B; }
    .badge-danger  { background: #FDE4E1; color: #9B2C20; }

    .pager { display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 14px; color: var(--muted); }
    .pager a { font-weight: 700; color: var(--brown); }
    .pager .off { opacity: .4; }

    .btn-export {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 11px 18px; border: 1.5px solid var(--brown); border-radius: 10px;
    font-size: 14px; font-weight: 700; color: var(--brown); white-space: nowrap;
    transition: background-color .2s;
}
.btn-export:hover { background: var(--gold-wash); }
</style>
@endpush

@section('content')
<div class="admin-wrap">

    <div class="admin-head">
        <div>
            <h2>Data Pendaftar</h2>
            <p>{{ $daftar->total() }} pendaftaran{{ $cari ? ' untuk "' . $cari . '"' : '' }}. Yang perlu diperiksa ada di paling atas.</p>
        </div>

        <form method="GET" action="{{ route('admin.pendaftar.index') }}" class="search">
            @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari nama atau NIK" autocomplete="off">
            <button type="submit" class="btn-primary">Cari</button>
            @if ($cari)
                <a href="{{ route('admin.pendaftar.index', array_filter(['status' => $status])) }}" class="search-reset">Reset</a>
            @endif
            <a href="{{ route('admin.pendaftar.rekap', array_filter(['status' => $status, 'cari' => $cari])) }}" class="btn-export">Unduh rekap (CSV)</a>
        </form>
    </div>

    @php
        $statusInfo = [
            'menunggu'         => ['Menunggu verifikasi', 'badge-warning'],
            'sudah_diperbaiki' => ['Sudah diperbaiki',    'badge-blue'],
            'perlu_perbaikan'  => ['Perlu diperbaiki',    'badge-fix'],
            'diterima'         => ['Diterima',            'badge-success'],
            'ditolak'          => ['Ditolak',             'badge-danger'],
        ];

        $tombol = [
            ''                 => 'Semua',
            'menunggu'         => 'Menunggu',
            'sudah_diperbaiki' => 'Sudah diperbaiki',
            'perlu_perbaikan'  => 'Perlu diperbaiki',
            'diterima'         => 'Diterima',
            'ditolak'          => 'Ditolak',
        ];
    @endphp

    <nav class="tabs" aria-label="Saring berdasarkan status">
        @foreach ($tombol as $kode => $nama)
            @php
                $banyak = $kode === '' ? $jumlah->sum() : $jumlah->get($kode, 0);
                $aktif  = ($status ?? '') === $kode;
            @endphp
            <a href="{{ route('admin.pendaftar.index', array_filter(['status' => $kode, 'cari' => $cari])) }}"
               class="tab {{ $aktif ? 'on' : '' }}">{{ $nama }} <span>{{ $banyak }}</span></a>
        @endforeach
    </nav>

    <section class="panel-box">
        <div class="table-scroll">
            <table class="tbl">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Dikirim</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftar as $item)
                        @php [$label, $kelas] = $statusInfo[$item->status] ?? ['Menunggu verifikasi', 'badge-warning']; @endphp
                        <tr>
                            <td class="strong">{{ $item->nama_lengkap ?: 'Data belum lengkap' }}</td>
                            <td>{{ $item->nik ?: '-' }}</td>
                            <td>{{ $item->created_at->translatedFormat('d M Y') }}</td>
                            <td><span class="badge {{ $kelas }}">{{ $label }}</span></td>
                            <td><a href="{{ route('admin.pendaftar.show', $item) }}" class="link-detail">Periksa</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-row">Tidak ada pendaftaran yang ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if ($daftar->hasPages())
        <div class="pager">
            @if ($daftar->onFirstPage())
                <span class="off">&larr; Sebelumnya</span>
            @else
                <a href="{{ $daftar->previousPageUrl() }}">&larr; Sebelumnya</a>
            @endif

            <span>Halaman {{ $daftar->currentPage() }} dari {{ $daftar->lastPage() }}</span>

            @if ($daftar->hasMorePages())
                <a href="{{ $daftar->nextPageUrl() }}">Berikutnya &rarr;</a>
            @else
                <span class="off">Berikutnya &rarr;</span>
            @endif
        </div>
    @endif

</div>
@endsection