<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Data Pendaftar') | {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- CSS bersama: public/css/user.css --}}
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">

    {{-- CSS khusus halaman --}}
    @stack('styles')

    @vite(['resources/js/app.js'])
</head>
<body>

<div x-data="{ open: false }" class="app-layout">

    <!-- Overlay Mobile -->
    <div x-show="open" x-cloak @click="open = false" class="mobile-overlay"></div>

    <!-- Sidebar ADMIN -->
    <aside :class="open ? 'open' : ''" class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">A</div>
            <span class="sidebar-title">Dashboard Admin</span>
        </div>

        <nav class="sidebar-nav">
    <a href="{{ route('admin.dashboard') }}"
       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <svg class="nav-icon" viewBox="0 0 24 24"><path d="M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10"/></svg>
        Dashboard
    </a>
    <a href="{{ route('admin.pendaftar.index') }}"
       class="nav-link {{ request()->routeIs('admin.pendaftar.*') ? 'active' : '' }}">
        <svg class="nav-icon" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Data Pendaftar
    </a>
    <a href="{{ route('admin.pengumuman.index') }}"
    class="nav-link {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">
        <svg class="nav-icon" viewBox="0 0 24 24"><path d="M3 11l18-5v12L3 14v-3zM11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
        Pengumuman
    </a>
</nav>
    </aside>

    <!-- Konten Kanan -->
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button @click="open = true" class="mobile-menu-btn" aria-label="Buka menu">
                    <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="page-title">@yield('page_title', 'Data Pendaftar')</h1>
            </div>

            <div x-data="{ menu: false }" @click.outside="menu = false" class="topbar-right">
                <button @click="menu = !menu" class="profile-btn">
                    <div class="profile-info">
                        <p class="profile-name">{{ Auth::user()->name }}</p>
                        <p class="profile-email">{{ Auth::user()->email }}</p>
                    </div>
                    <div class="profile-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <svg class="profile-caret" viewBox="0 0 24 24"><path d="M6 9l6 6 6-6"/></svg>
                </button>

                <div x-show="menu" x-cloak class="dropdown-menu">
                    <a href="{{ route('profile.edit') }}" class="dropdown-item">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item dropdown-divider">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="content-area">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>