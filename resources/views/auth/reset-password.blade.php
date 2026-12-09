@extends('layouts.layoutauth')

@section('title', 'Kata Sandi Baru')
@section('judul', 'Buat Kata Sandi Baru')
@section('sub', 'Pilih kata sandi baru untuk akun Anda.')

@php
    $pesan = function (string $m): string {
        return match (true) {
            str_contains($m, 'passwords.token') || str_contains($m, 'token is invalid') => 'Tautan sudah kedaluwarsa atau tidak valid. Silakan minta tautan baru.',
            str_contains($m, 'passwords.user') || str_contains($m, "can't find")        => 'Email tidak ditemukan. Silakan minta tautan baru.',
            str_contains($m, 'confirm')                                                  => 'Konfirmasi kata sandi tidak cocok.',
            str_contains($m, 'at least') || str_contains($m, 'validation.min')           => 'Kata sandi minimal 8 karakter.',
            str_contains($m, 'validation.email') || str_contains($m, 'valid email')      => 'Format email tidak valid.',
            str_contains($m, 'required')                                                 => 'Kolom ini wajib diisi.',
            default => $m,
        };
    };
@endphp

@section('content')

    <form method="POST" action="{{ route('password.store') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="a-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}"
                   readonly autocomplete="username"
                   class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
            @error('email') <p class="a-err">{{ $pesan($message) }}</p> @enderror
        </div>

        <div class="a-field">
            <label for="password">Kata sandi baru</label>
            <div class="a-pass">
                <input type="password" id="password" name="password"
                       autocomplete="new-password" placeholder="Minimal 8 karakter"
                       class="{{ $errors->has('password') ? 'is-invalid' : '' }}">
                <button type="button" class="a-eye" data-target="password" aria-label="Tampilkan kata sandi">
                    <svg viewBox="0 0 24 24"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
            </div>
            @error('password') <p class="a-err">{{ $pesan($message) }}</p> @enderror
        </div>

        <div class="a-field">
            <label for="password_confirmation">Ulangi kata sandi baru</label>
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

        <button type="submit" class="btn-primary a-submit">Simpan Kata Sandi</button>
    </form>

    <p class="a-help"><a href="{{ route('password.request') }}" class="a-link">Minta tautan baru</a></p>

    <script>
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