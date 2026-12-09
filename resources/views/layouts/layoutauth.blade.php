@php
    $sekolah = config('sekolah');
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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') | {{ $sekolah['nama'] }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="auth">
    <div class="auth-inner">

        <div class="auth-head">
            <p class="auth-school">{{ $sekolah['nama'] }}</p>
            <h1 class="auth-title">@yield('judul', 'Selamat Datang')</h1>
            <p class="auth-sub">@yield('sub')</p>
        </div>

        <div class="auth-card">
            <div class="auth-badge">
                @if ($logo)
                    <img src="{{ $logo }}" alt="">
                @else
                    <svg viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                @endif
            </div>

            @yield('content')
        </div>

    </div>
</div>

</body>
</html>