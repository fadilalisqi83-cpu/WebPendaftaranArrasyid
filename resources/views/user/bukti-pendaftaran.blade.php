@extends('layouts.layoutuser')

@section('title', 'Bukti Pendaftaran')
@section('page_title', 'Histori')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/bukti.css') }}">
<style>
    .bp-wrap { width: 100%; max-width: 860px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }
    .bp-back { display: inline-block; font-size: 14px; font-weight: 600; color: var(--muted); }
    .bp-back:hover { color: var(--ink); }
    .bp-head h2 { margin-top: 8px; font-size: 28px; font-weight: 800; color: var(--ink); }
    .bp-head p { margin-top: 6px; font-size: 15px; line-height: 1.6; color: var(--muted); }

    .bp-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 18px; }
    .bp-actions .btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; font-size: 15px; }
    .bp-actions .btn-primary svg { width: 18px; height: 18px; stroke: currentColor; stroke-width: 2.2; fill: none; stroke-linecap: round; stroke-linejoin: round; }

    /* Kertas A4 */
    .bp-scroll { overflow-x: auto; padding: 4px 0 8px; }
    .kertas {
        width: 793px; margin: 0 auto; padding: 30px 40px;
        background: #FFFFFF; border: 1px solid var(--line); border-radius: 4px;
        box-shadow: 0 10px 30px -12px rgba(58, 36, 21, 0.25);
    }
    @media (max-width: 880px) { .kertas { zoom: .65; } }
    @media (max-width: 520px) { .kertas { zoom: .44; } }
</style>
@endpush

@section('content')
<div class="bp-wrap">

    <div class="bp-head">
        <a href="{{ route('histori.index') }}" class="bp-back">&larr; Kembali ke histori</a>
        <h2>Bukti Pendaftaran</h2>
        <p>Simpan bukti ini sebagai PDF supaya bisa dicetak kapan saja tanpa membuka website.</p>
    </div>

    <div class="bp-actions">
        <a href="{{ route('bukti.unduh', $p) }}" class="btn-primary">
            <svg viewBox="0 0 24 24"><path d="M12 4v12m0 0l-4-4m4 4l4-4M4 20h16"/></svg>
            Simpan PDF
        </a>
    </div>

    <div class="bp-scroll">
        <div class="kertas">
            @include('user.kertas-bukti')
        </div>
    </div>

</div>
@endsection