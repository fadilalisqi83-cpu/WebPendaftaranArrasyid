@extends('layouts.layoutauth')

@section('title', 'Masuk')
@section('judul', 'Selamat Datang')
@section('sub')
    Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
@endsection

@php
    // Pesan error dibuat berbahasa Indonesia apa pun bahasa aplikasinya
    $pesan = function (string $m): string {
        return match (true) {
            str_contains($m, 'auth.failed') || str_contains($m, 'do not match') => 'Email atau kata sandi salah.',
            str_contains($m, 'throttle') || str_contains($m, 'Too many')        => 'Terlalu banyak percobaan masuk. Coba lagi beberapa saat lagi.',
            str_contains($m, 'validation.email') || str_contains($m, 'valid email') => 'Format email tidak valid.',
            str_contains($m, 'validation.required') || str_contains($m, 'required') => 'Kolom ini wajib diisi.',
            default => $m,
        };
    };
@endphp

@section('content')

    @if (session('status'))
    <div class="auth-status" role="status">Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.</div>
    @endif

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="a-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   autocomplete="username" placeholder="nama@email.com"
                   class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
            @error('email') <p class="a-err">{{ $pesan($message) }}</p> @enderror
        </div>

        <div class="a-field">
            <label for="password">Kata sandi</label>
            <div class="a-pass">
                <input type="password" id="password" name="password"
                       autocomplete="current-password" placeholder="Kata sandi"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                <button type="button" class="a-eye" id="toggle-pass" aria-label="Tampilkan kata sandi">
                    <svg viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            @error('password') <p class="a-err">{{ $pesan($message) }}</p> @enderror
        </div>

        <label class="a-check">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <span>Ingat saya</span>
        </label>

        <button type="submit" class="btn-primary a-submit">Masuk</button>
    </form>

   <p class="a-help"><a href="{{ route('password.request') }}" class="a-link">Lupa kata sandi?</a></p>
    <script>
        (function () {
            var input = document.getElementById('password');
            var btn = document.getElementById('toggle-pass');
            btn.addEventListener('click', function () {
                var tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                btn.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        })();
    </script>

@endsection