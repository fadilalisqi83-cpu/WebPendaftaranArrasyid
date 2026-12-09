@extends('layouts.layoutuser')

@section('title', 'Isi Formulir')
@section('page_title', 'Formulir')

@section('content')
<div class="form-wrap">

    <div class="form-header">
        <a href="{{ route('formulir.panduan') }}" class="back-link">&larr; Kembali ke panduan</a>
        <h2>Formulir Pendaftaran</h2>
        <p>Isi data Ananda dengan lengkap dan sesuai dokumen asli. Tanda <span class="req">*</span> berarti wajib diisi.</p>
    </div>

    <form method="POST" action="{{ route('formulir.simpan') }}" enctype="multipart/form-data" id="form-pendaftaran" novalidate>
        @csrf
        @include('user.formulir.kolom-formulir', ['pendaftaran' => null, 'tombol' => 'Kirim Formulir'])
    </form>

</div>
@endsection