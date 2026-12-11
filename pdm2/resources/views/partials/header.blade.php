<header>
    <div class="w nav">
        <a class="brand" href="{{ route('beranda') }}">
            <img src="{{ asset('images/logo.png') }}" width="42" height="42" alt="Logo Muhammadiyah" style="border-radius:50%;background:#fff;padding:2px;flex:none">
            <span>Muhammadiyah Tebo<small>Pimpinan Daerah</small></span>
        </a>
        <nav id="nv" aria-label="Menu utama">
            <ul>
                <li><a href="{{ route('beranda') }}" @if(request()->routeIs('beranda')) aria-current="page" @endif>Beranda</a></li>
                <li><a href="{{ route('profil') }}" @if(request()->routeIs('profil')) aria-current="page" @endif>Profil</a></li>
                <li><a href="{{ route('pimpinan') }}" @if(request()->routeIs('pimpinan')) aria-current="page" @endif>Pimpinan</a></li>
                <li><a href="{{ route('majelis') }}" @if(request()->routeIs('majelis')) aria-current="page" @endif>Majelis</a></li>
                <li><a href="{{ route('amal-usaha') }}" @if(request()->routeIs('amal-usaha')) aria-current="page" @endif>Amal Usaha</a></li>
                <li><a href="{{ route('berita.index') }}" @if(request()->routeIs('berita.*')) aria-current="page" @endif>Berita</a></li>
                <li><a href="{{ route('agenda') }}" @if(request()->routeIs('agenda')) aria-current="page" @endif>Agenda</a></li>
                <li><a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" @if(request()->routeIs('admin.*') || request()->routeIs('login')) aria-current="page" @endif>Sistem</a></li>
                <li><a href="{{ route('kontak') }}" @if(request()->routeIs('kontak')) aria-current="page" @endif>Kontak</a></li>
            </ul>
        </nav>
        <div style="display:flex;gap:8px">
            <button class="ic" id="mb" aria-label="Buka menu" title="Menu"><i class="fa-solid fa-bars"></i></button>
        </div>
    </div>
</header>
