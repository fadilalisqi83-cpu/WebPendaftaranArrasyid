@extends('layouts.layoutauth')

@section('title', 'Lupa Kata Sandi')
@section('judul', 'Lupa Kata Sandi?')
@section('sub', 'Masukkan email akun Anda, kami kirimkan tautan untuk membuat kata sandi baru.')

@php
    $pesan = function (string $m): string {
        return match (true) {
            str_contains($m, 'passwords.user') || str_contains($m, "can't find")     => 'Email ini belum terdaftar.',
            str_contains($m, 'passwords.throttled') || str_contains($m, 'wait')       => 'Mohon tunggu sebentar sebelum meminta tautan lagi.',
            str_contains($m, 'validation.email') || str_contains($m, 'valid email')   => 'Format email tidak valid.',
            str_contains($m, 'required')                                              => 'Kolom ini wajib diisi.',
            default => $m,
        };
    };
@endphp

@section('content')

    @if (session('status'))
        <div class="auth-status" role="status">
            Tautan untuk membuat kata sandi baru sudah dikirim ke email Anda.
            Periksa kotak masuk, dan buka folder spam jika belum muncul.
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <div class="a-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   autocomplete="username" placeholder="nama@email.com"
                   class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
            @error('email') <p class="a-err">{{ $pesan($message) }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary a-submit">Kirim Tautan</button>
    </form>

    <p class="a-help"><a href="{{ route('login') }}" class="a-link">Kembali ke halaman masuk</a></p>

@endsection