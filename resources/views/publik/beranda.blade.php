@extends('layouts.app')

@section('title', 'Pimpinan Daerah Muhammadiyah Tebo')

@section('content')
<div class="hero">
    <div class="w">
        <div>
            <h1>Pimpinan Daerah Muhammadiyah Kabupaten Tebo</h1>
            <p>Meningkatkan Sinergi Dengan Seluruh Komponen Umat, Bangsa, Dan Kemitraan Internasional Agar Tercipta Pranata Sosial Berkemajuan Bagi Tumbuh Dan Berkembangnya Nilai-Nilai Islam Di Indonesia Sebagaimana Tujuan Muhammadiyah, Dengan Tetap Meningkatkan Kualitas Persyarikatan Dan Amal Usaha Secara Berkesinambungan.</p>
            <p style="display:flex;gap:10px;flex-wrap:wrap">
                <a class="btn" href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">Masuk Sistem Informasi</a>
                <a class="btn o" href="{{ route('agenda') }}">Lihat agenda</a>
            </p>
        </div>
    </div>
</div>

<div class="w sw">
    <div class="stats">
        <div><b>{{ $stats['cabang'] }}</b><span>Cabang</span></div>
        <div><b>{{ $stats['ranting'] }}</b><span>Ranting</span></div>
        <div><b>{{ $stats['anggota'] }}</b><span>Anggota</span></div>
        <div><b>{{ $stats['kegiatan'] }}</b><span>Kegiatan</span></div>
    </div>

    <h2 style="margin-top:48px">Jelajahi situs</h2>
    <div class="grid" id="qk" style="padding-bottom:56px">
        <a href="{{ route('profil') }}" class="card">
            <h3>Profil</h3>
            <p>Visi, misi, dan sejarah singkat persyarikatan.</p>
        </a>
        <a href="{{ route('pimpinan') }}" class="card">
            <h3>Pimpinan</h3>
            <p>Susunan Pimpinan Daerah periode berjalan.</p>
        </a>
        <a href="{{ route('majelis') }}" class="card">
            <h3>Majelis</h3>
            <p>Majelis, lembaga, dan organisasi otonom.</p>
        </a>
        <a href="{{ route('amal-usaha') }}" class="card">
            <h3>Amal Usaha</h3>
            <p>Sekolah, kesehatan, dan layanan sosial.</p>
        </a>
        <a href="{{ route('berita.index') }}" class="card">
            <h3>Berita</h3>
            <p>Kabar dan kajian terbaru.</p>
        </a>
        <a href="{{ route('agenda') }}" class="card">
            <h3>Agenda</h3>
            <p>Jadwal kegiatan terdekat.</p>
        </a>
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="card">
            <h3>Sistem</h3>
            <p>Kelola data organisasi, kegiatan, dan administrasi.</p>
        </a>
        <a href="{{ route('kontak') }}" class="card">
            <h3>Kontak</h3>
            <p>Kirim pesan ke sekretariat.</p>
        </a>
    </div>
</div>
@endsection
