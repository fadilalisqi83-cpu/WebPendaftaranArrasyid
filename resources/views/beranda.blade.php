@php
    $sekolah = config('sekolah');
    $keadaan = $bukaTutup->keadaan();

    $logo = null;
    foreach (['png', 'jpg', 'jpeg'] as $ext) {
        if (file_exists(public_path("images/logo-sekolah.$ext"))) {
            $logo = asset("images/logo-sekolah.$ext");
            break;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $sekolah['nama'] }} | Penerimaan Peserta Didik Baru</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
</head>
<body>

<div class="page">
    <div class="inner">
        <div class="card">

            <div class="badge">
                @if ($logo)
                    <img src="{{ $logo }}" alt="">
                @else
                    <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                @endif
            </div>

            <p class="school">{{ $sekolah['nama'] }}</p>
            <h1 class="title">Selamat Datang</h1>
            <p class="sub">Penerimaan Peserta Didik Baru</p>

            @if ($keadaan === 'dibuka')
                <span class="chip chip-ok"><i></i>Pendaftaran dibuka sampai {{ $bukaTutup->tanggal_tutup?->translatedFormat('d F Y') }}</span>
            @elseif ($keadaan === 'penuh')
                <span class="chip chip-warn"><i></i>Kuota pendaftaran sudah penuh</span>
            @else
                <span class="chip chip-no"><i></i>Pendaftaran sedang ditutup</span>
            @endif

            <div class="actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-solid">Buka Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-solid">Daftar</a>
                    <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                @endauth
            </div>

        </div>
    </div>
</div>

</body>
</html>