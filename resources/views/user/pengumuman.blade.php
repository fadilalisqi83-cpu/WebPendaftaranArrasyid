@extends('layouts.layoutuser')

@section('title', 'Pengumuman')
@section('page_title', 'Pengumuman')

@push('styles')
<style>
    .a-wrap { width: 100%; max-width: 860px; margin: 0 auto; display: flex; flex-direction: column; gap: 18px; }
    .a-head h2 { font-size: 28px; font-weight: 800; color: var(--ink); }
    .a-head p { margin-top: 8px; font-size: 15px; color: var(--muted); }

    .a-card {
        background: var(--white); border: 1px solid var(--line); border-left: 5px solid var(--gold);
        border-radius: 14px; padding: 20px 24px; box-shadow: 0 1px 2px rgba(58, 36, 21, 0.04);
    }
    .a-date { font-size: 13px; font-weight: 600; color: var(--muted); }
    .a-title { margin-top: 4px; font-size: 18px; font-weight: 800; color: var(--ink); }
    .a-body { margin-top: 10px; font-size: 15px; line-height: 1.7; color: var(--text); word-break: break-word; }

    .a-empty { text-align: center; background: var(--white); border: 1px dashed #E6D3A3; border-radius: 16px; padding: 40px 24px; font-size: 15px; color: var(--muted); }

    .pager { display: flex; align-items: center; justify-content: space-between; gap: 12px; font-size: 14px; color: var(--muted); }
    .pager a { font-weight: 700; color: var(--brown); }
    .pager .off { opacity: .4; }
</style>
@endpush

@section('content')
<div class="a-wrap">

    <div class="a-head">
        <h2>Pengumuman</h2>
        <p>Informasi terbaru dari sekolah.</p>
    </div>

    @forelse ($daftar as $item)
        <article class="a-card">
            <p class="a-date">{{ $item->tanggal->translatedFormat('d F Y') }}</p>
            <h3 class="a-title">{{ $item->judul }}</h3>
            @if ($item->isi)
                <p class="a-body">{!! nl2br(e($item->isi)) !!}</p>
            @endif
        </article>
    @empty
        <div class="a-empty">Belum ada pengumuman.</div>
    @endforelse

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