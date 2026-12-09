@extends('layouts.layoutuser')

@section('title', 'Perbaiki Formulir')
@section('page_title', 'Formulir')

@section('content')
<div class="form-wrap">

    <div class="form-header">
        <a href="{{ route('histori.index') }}" class="back-link">&larr; Kembali ke histori</a>
        <h2>Perbaiki Formulir</h2>
        <p>Ubah data yang perlu diperbaiki, lalu kirim kembali. Tanda <span class="req">*</span> berarti wajib diisi.</p>
    </div>

    @if ($pendaftaran->status === 'perlu_perbaikan')
        <div class="info-box info-fix">
            <strong>Yang perlu diperbaiki</strong>
            {!! nl2br(e($pendaftaran->catatan_admin ?: 'Silakan periksa kembali data dan berkas Ananda.')) !!}
        </div>
    @elseif ($pendaftaran->status === 'diterima')
        <div class="info-box info-warning">
            <strong>Perhatian</strong>
            Pendaftaran ini sudah diterima. Jika Ayah/Bunda mengubah data atau berkas, status akan kembali menjadi "Menunggu verifikasi" sampai panitia memeriksa ulang.
        </div>
    @endif

    <form method="POST" action="{{ route('formulir.perbarui', $pendaftaran) }}" enctype="multipart/form-data" id="form-pendaftaran" novalidate>
        @csrf
        @method('PUT')
        @include('user.formulir.kolom-formulir', ['pendaftaran' => $pendaftaran, 'tombol' => 'Kirim Perbaikan'])
    </form>

</div>
@endsection