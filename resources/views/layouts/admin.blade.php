<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <title>@yield('title', 'Panel Admin | PDM Tebo')</title>
    @vite(['resources/css/pdm.css', 'resources/js/pdm.js'])
    @stack('styles')
</head>
<body>
    <header>
        <div class="w nav" style="max-width:100%;padding:0 24px">
            <div style="display:flex;align-items:center;gap:12px">
                <button class="ic" id="sidebar-toggle" aria-label="Buka sidebar" style="display:none"><i class="fa-solid fa-bars"></i></button>
                <a class="brand" href="{{ route('admin.dashboard') }}">
                    <img src="{{ asset('images/logo.png') }}" width="38" height="38" alt="Logo Muhammadiyah" style="border-radius:50%;background:#fff;padding:2px;flex:none">
                    <span>Sistem Informasi PDM Tebo<small>Panel Administrator ({{ ucfirst(auth()->user()->role) }})</small></span>
                </a>
            </div>
            <div style="display:flex;align-items:center;gap:10px">
                <a href="{{ route('beranda') }}" class="btn o" style="padding:7px 14px;font-size:13px" target="_blank">Lihat Situs <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0">
                    @csrf
                    <button type="submit" class="btn o" style="padding:7px 14px;font-size:13px"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <div class="admin-wrap">
        <aside class="sidebar">
            <div class="label">Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="{{ route('admin.pesan.index') }}" class="{{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}"><i class="fa-solid fa-envelope"></i> Pesan Masuk</a>

            @if(auth()->user()->isAdmin())
                <div class="label">Organisasi</div>
                <a href="{{ route('admin.pimpinan.index') }}" class="{{ request()->routeIs('admin.pimpinan.*') ? 'active' : '' }}"><i class="fa-solid fa-user-tie"></i> Pimpinan</a>
            @endif

            @if(auth()->user()->hasRole(['admin', 'operator']))
                @if(!auth()->user()->isAdmin())<div class="label">Organisasi</div>@endif
                <a href="{{ route('admin.cabang.index') }}" class="{{ request()->routeIs('admin.cabang.*') ? 'active' : '' }}"><i class="fa-solid fa-sitemap"></i> Cabang</a>
                <a href="{{ route('admin.ranting.index') }}" class="{{ request()->routeIs('admin.ranting.*') ? 'active' : '' }}"><i class="fa-solid fa-code-branch"></i> Ranting</a>
                <a href="{{ route('admin.majelis.index') }}" class="{{ request()->routeIs('admin.majelis.*') ? 'active' : '' }}"><i class="fa-solid fa-layer-group"></i> Majelis &amp; Ortom</a>
                <a href="{{ route('admin.amal-usaha.index') }}" class="{{ request()->routeIs('admin.amal-usaha.*') ? 'active' : '' }}"><i class="fa-solid fa-building"></i> Amal Usaha</a>
            @endif

            @if(auth()->user()->hasRole(['admin', 'sekretaris']))
                <div class="label">Keanggotaan &amp; Administrasi</div>
                <a href="{{ route('admin.anggota.index') }}" class="{{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}"><i class="fa-solid fa-users"></i> Anggota</a>
                <a href="{{ route('admin.kegiatan.index') }}" class="{{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}"><i class="fa-solid fa-calendar-days"></i> Kegiatan</a>
                <a href="{{ route('admin.surat.index') }}" class="{{ request()->routeIs('admin.surat.*') ? 'active' : '' }}"><i class="fa-solid fa-file-lines"></i> Surat Masuk &amp; Keluar</a>
            @endif

            @if(auth()->user()->hasRole(['admin', 'operator']))
                <div class="label">Publikasi</div>
                <a href="{{ route('admin.berita.index') }}" class="{{ request()->routeIs('admin.berita.*') ? 'active' : '' }}"><i class="fa-solid fa-newspaper"></i> Berita &amp; Kajian</a>
            @endif

            @if(auth()->user()->isAdmin())
                <div class="label">Sistem</div>
                <a href="{{ route('admin.pengguna.index') }}" class="{{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"><i class="fa-solid fa-user-shield"></i> Pengguna</a>
                <a href="{{ route('admin.pengaturan.index') }}" class="{{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> Pengaturan Situs</a>
                <a href="{{ route('admin.log.index') }}" class="{{ request()->routeIs('admin.log.*') ? 'active' : '' }}"><i class="fa-solid fa-clock-rotate-left"></i> Log Aktivitas</a>
            @endif
        </aside>

        <div class="admin-content">
            @include('partials.alerts')
            @yield('content')
        </div>
    </div>

    @stack('scripts')
    <style>
        @media(max-width:860px){
            #sidebar-toggle{display:inline-grid!important;place-items:center}
        }
    </style>
</body>
</html>
