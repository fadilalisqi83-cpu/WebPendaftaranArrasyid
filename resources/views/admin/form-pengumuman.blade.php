@extends('layouts.layoutadmin')

@section('title', $pengumuman ? 'Edit Pengumuman' : 'Buat Pengumuman')
@section('page_title', 'Pengumuman')

@push('styles')
<style>
    .admin-wrap { width: 100%; max-width: 760px; margin: 0 auto; display: flex; flex-direction: column; gap: 20px; }
    .back { display: inline-block; font-size: 14px; font-weight: 600; color: var(--muted); }
    .back:hover { color: var(--ink); }
    .admin-head h2 { margin-top: 8px; font-size: 28px; font-weight: 800; color: var(--ink); }

    .card { background: var(--white); border: 1px solid var(--line); border-radius: 16px; padding: 26px; box-shadow: 0 1px 2px rgba(58, 36, 21, 0.04); }
    .field + .field { margin-top: 18px; }
    .field label { display: block; margin-bottom: 7px; font-size: 14px; font-weight: 600; color: var(--ink); }
    .req { color: #C2412D; font-weight: 700; }

    .field input, .field textarea {
        width: 100%; padding: 12px 14px; font: inherit; font-size: 15px; color: var(--text);
        background: var(--white); border: 1.5px solid var(--line); border-radius: 10px;
        transition: border-color .2s, box-shadow .2s;
    }
    .field textarea { resize: vertical; line-height: 1.6; }
    .field input:focus, .field textarea:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(247, 185, 43, 0.25); }
    .field .is-invalid { border-color: #D9644F; background: #FFF8F6; }
    .hint { margin-top: 6px; font-size: 13px; color: var(--muted); }
    .err { margin-top: 6px; font-size: 13px; font-weight: 500; color: #B3382A; }

    .btn-row { display: flex; align-items: center; justify-content: flex-end; gap: 18px; margin-top: 24px; }
    .btn-batal { font-size: 14px; font-weight: 700; color: var(--muted); }
    .btn-batal:hover { color: var(--ink); }
    .btn-row .btn-primary { padding: 12px 26px; font-size: 15px; }
</style>
@endpush

@section('content')
<div class="admin-wrap">

    <div class="admin-head">
        <a href="{{ route('admin.pengumuman.index') }}" class="back">&larr; Kembali ke daftar</a>
        <h2>{{ $pengumuman ? 'Edit Pengumuman' : 'Buat Pengumuman' }}</h2>
    </div>

    <form method="POST"
          action="{{ $pengumuman ? route('admin.pengumuman.update', $pengumuman) : route('admin.pengumuman.store') }}"
          novalidate>
        @csrf
        @if ($pengumuman) @method('PUT') @endif

        <section class="card">
            <div class="field">
                <label for="judul">Judul <span class="req">*</span></label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $pengumuman?->judul) }}" maxlength="150" autocomplete="off" class="{{ $errors->has('judul') ? 'is-invalid' : '' }}">
                @error('judul') <p class="err">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="tanggal">Tanggal <span class="req">*</span></label>
                <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $pengumuman?->tanggal?->format('Y-m-d') ?? now()->toDateString()) }}" class="{{ $errors->has('tanggal') ? 'is-invalid' : '' }}">
                @error('tanggal') <p class="err">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="isi">Isi pengumuman <span class="req">*</span></label>
                <textarea id="isi" name="isi" rows="8" maxlength="3000" class="{{ $errors->has('isi') ? 'is-invalid' : '' }}">{{ old('isi', $pengumuman?->isi) }}</textarea>
                @error('isi')
                    <p class="err">{{ $message }}</p>
                @else
                    <p class="hint">Baris baru tetap terbaca. Maksimal 3000 karakter.</p>
                @enderror
            </div>

            <div class="btn-row">
                <a href="{{ route('admin.pengumuman.index') }}" class="btn-batal">Batal</a>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </section>
    </form>

</div>
@endsection 