@extends('layouts.admin')

@section('title', 'Pengaturan Situs | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Pengaturan Situs</h2>
</div>

<div class="card" style="max-width:720px">
    <form method="POST" action="{{ route('admin.pengaturan.update') }}">
        @csrf
        @method('PUT')

        <label>Periode Kepengurusan <input name="periode" value="{{ old('periode', $pengaturan['periode'] ?? '') }}"></label>
        <label>Profil Singkat <textarea name="profil" rows="3">{{ old('profil', $pengaturan['profil'] ?? '') }}</textarea></label>
        <label>Visi <textarea name="visi" rows="3">{{ old('visi', $pengaturan['visi'] ?? '') }}</textarea></label>
        <label>Misi (satu poin per baris) <textarea name="misi" rows="5">{{ old('misi', $pengaturan['misi'] ?? '') }}</textarea></label>
        <label>Alamat Sekretariat <input name="alamat" value="{{ old('alamat', $pengaturan['alamat'] ?? '') }}"></label>
        <div class="g2" style="gap:12px">
            <label>Telepon <input name="telepon" value="{{ old('telepon', $pengaturan['telepon'] ?? '') }}"></label>
            <label>Surel (Email) <input type="email" name="email" value="{{ old('email', $pengaturan['email'] ?? '') }}"></label>
        </div>
        <label>Nomor WhatsApp (format 628xxx tanpa +) <input name="whatsapp" value="{{ old('whatsapp', $pengaturan['whatsapp'] ?? '') }}"></label>

        <button type="submit" class="btn">Simpan Pengaturan</button>
    </form>
</div>
@endsection
