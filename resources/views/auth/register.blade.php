@extends('layouts.layoutauth')

@section('title', 'Daftar')
@section('judul', 'Buat Akun')
@section('sub')
    Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
@endsection

@php
    // Pesan error dibuat berbahasa Indonesia apa pun bahasa aplikasinya
    $pesan = function (string $m): string {
        return match (true) {
            str_contains($m, 'taken') || str_contains($m, 'unique')                 => 'Email ini sudah terdaftar. Silakan masuk.',
            str_contains($m, 'confirm')                                              => 'Konfirmasi kata sandi tidak cocok.',
            str_contains($m, 'at least') || str_contains($m, 'validation.min')       => 'Kata sandi minimal 8 karakter.',
            str_contains($m, 'greater than') || str_contains($m, 'validation.max')   => 'Isian terlalu panjang (maksimal 255 karakter).',
            str_contains($m, 'validation.email') || str_contains($m, 'valid email')  => 'Format email tidak valid.',
            str_contains($m, 'lowercase')                                            => 'Email harus ditulis dengan huruf kecil.',
            str_contains($m, 'required')                                             => 'Kolom ini wajib diisi.',
            default => $m,
        };
    };
@endphp

@section('content')

    <form method="POST" action="{{ route('register') }}" novalidate>
        @csrf

        <div class="a-field">
            <label for="name">Nama lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   autocomplete="name" placeholder="Nama Ayah/Bunda"
                   class="{{ $errors->has('name') ? 'is-invalid' : '' }}">
            @error('name') <p class="a-err">{{ $pesan($message) }}</p> @enderror
        </div>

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
                       autocomplete="new-password" placeholder="Minimal 8 karakter"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                <button type="button" class="a-eye" data-target="password" aria-label="Tampilkan kata sandi">
                    <svg viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            @error('password')
                <p class="a-err">{{ $pesan($message) }}</p>
            @else
                <p class="a-hint">Gunakan kombinasi huruf dan angka agar lebih aman.</p>
            @enderror
        </div>

        <div class="a-field">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <div class="a-pass">
                <input type="password" id="password_confirmation" name="password_confirmation"
                       autocomplete="new-password" placeholder="Ketik ulang kata sandi"
                       class="{{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}">
                <button type="button" class="a-eye" data-target="password_confirmation" aria-label="Tampilkan kata sandi">
                    <svg viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            @error('password_confirmation') <p class="a-err">{{ $pesan($message) }}</p> @enderror
        </div>

        <button type="submit" class="btn-primary a-submit">Daftar</button>
    </form>

    <script>
        // Tombol mata: tampilkan / sembunyikan kata sandi
        document.querySelectorAll('.a-eye').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                var tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';
                btn.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });
    </script>

@endsection