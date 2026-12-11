@extends('layouts.app')

@section('title', 'Masuk Sistem Informasi | PDM Tebo')

@section('content')
<section style="min-height:72vh;padding-top:56px">
    <div class="w">
        <h2>Sistem Informasi Terintegrasi</h2>
        <p class="lead">Satu aplikasi web untuk mengelola data organisasi, kegiatan, dan administrasi PDM Tebo. Data yang diinput admin langsung tampil di halaman publik.</p>

        <div class="grid" style="margin-bottom:28px">
            <div class="card">
                <h3>Data Organisasi</h3>
                <p>Pimpinan, cabang, ranting, dan jumlah anggota.</p>
            </div>
            <div class="card">
                <h3>Data Kegiatan</h3>
                <p>Perencanaan, jadwal, lokasi, dan status kegiatan.</p>
            </div>
            <div class="card">
                <h3>Administrasi</h3>
                <p>Surat masuk dan keluar beserta status penanganannya.</p>
            </div>
        </div>

        <div class="card" style="max-width:400px">
            <h3>Masuk Admin</h3>

            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                </label>
                <label>
                    Kata sandi
                    <input type="password" name="password" autocomplete="current-password" required>
                </label>
                <label style="display:flex;align-items:center;gap:8px;font-weight:400">
                    <input type="checkbox" name="remember" style="width:auto">
                    Ingat saya
                </label>
                <button type="submit" class="btn">Masuk</button>
            </form>
        </div>
    </div>
</section>
@endsection
