@extends('layouts.layoutadmin')

@section('title', 'Pengumuman')
@section('page_title', 'Pengumuman')

@push('styles')
<style>
    .admin-wrap { width: 100%; max-width: 1000px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }
    .admin-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 16px; }
    .admin-head h2 { font-size: 28px; font-weight: 800; color: var(--ink); }
    .admin-head p { margin-top: 6px; font-size: 15px; color: var(--muted); }

    .ok-box {
        background: #EAF8EF; border: 1px solid #BFE8CF; color: #17653B;
        border-radius: 14px; padding: 14px 18px; font-size: 14px; line-height: 1.6;
    }

    .p-item { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 12px 20px; padding: 18px 22px; border-top: 1px solid var(--line-soft); }
    .p-item:first-child { border-top: none; }
    .p-main { flex: 1; min-width: 220px; }
    .p-date { font-size: 13px; color: var(--muted); }
    .p-title { margin-top: 2px; font-size: 16px; font-weight: 700; color: var(--ink); }
    .p-excerpt { margin-top: 4px; font-size: 14px; line-height: 1.6; color: var(--muted); }
    .p-actions { display: flex; align-items: center; gap: 16px; }
    .btn-edit { padding: 7px 16px; border: 1.5px solid var(--brown); border-radius: 10px; font-size: 14px; font-weight: 700; color: var(--brown); }
    .btn-edit:hover { background: var(--gold-wash); }
    .btn-del { font-size: 14px; font-weight: 700; color: #B3382A; text-decoration: underline; }
    .p-empty { padding: 36px 22px; text-align: center; font-size: 14px; color: var(--muted); }

    .pager { display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 14px; color: var(--muted); }
    .pager a { font-weight: 700; color: var(--brown); }
    .pager .off { opacity: .4; }
</style>
@endpush

@section('content')
<div class="admin-wrap">

    <div class="admin-head">
        <div>
            <h2>Pengumuman</h2>
            <p>{{ $daftar->total() }} pengumuman. Yang terbaru ada di paling atas.</p>
        </div>
        <a href="{{ route('admin.pengumuman.create') }}" class="btn-primary">+ Buat Pengumuman</a>
    </div>

    @if (session('success'))
        <div class="ok-box" role="status">{{ session('success') }}</div>
    @endif

    <section class="panel-box">
        @forelse ($daftar as $item)
            <div class="p-item">
                <div class="p-main">
                    <p class="p-date">{{ $item->tanggal->translatedFormat('d F Y') }}</p>
                    <h3 class="p-title">{{ $item->judul }}</h3>
                    @if ($item->isi)
                        <p class="p-excerpt">{{ \Illuminate\Support\Str::limit($item->isi, 120) }}</p>
                    @endif
                </div>

                <div class="p-actions">
                    <a href="{{ route('admin.pengumuman.edit', $item) }}" class="btn-edit">Edit</a>
                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $item) }}"
                          onsubmit="return confirm('Hapus pengumuman ini? Tindakan ini tidak bisa dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-del">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="p-empty">Belum ada pengumuman. Klik "Buat Pengumuman" untuk menambah yang pertama.</p>
        @endforelse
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