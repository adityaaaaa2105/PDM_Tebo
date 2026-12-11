@extends('layouts.admin')

@section('title', ($pengguna->exists ? 'Ubah' : 'Tambah') . ' Pengguna | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>{{ $pengguna->exists ? 'Ubah' : 'Tambah' }} Pengguna</h2>
    <a href="{{ route('admin.pengguna.index') }}" class="btn o">← Kembali</a>
</div>

<div class="card" style="max-width:560px">
    <form method="POST" action="{{ $pengguna->exists ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}">
        @csrf
        @if($pengguna->exists) @method('PUT') @endif

        <label>Nama <input name="name" value="{{ old('name', $pengguna->name) }}" required></label>
        <label>Email <input type="email" name="email" value="{{ old('email', $pengguna->email) }}" required></label>
        <label>Peran
            <select name="role" required>
                <option value="admin" @selected(old('role', $pengguna->role) === 'admin')>Admin (Semua Akses)</option>
                <option value="sekretaris" @selected(old('role', $pengguna->role) === 'sekretaris')>Sekretaris (Surat, Kegiatan, Anggota)</option>
                <option value="operator" @selected(old('role', $pengguna->role) === 'operator')>Operator (Berita & Data Dasar)</option>
            </select>
        </label>
        <label>Kata Sandi {{ $pengguna->exists ? '(Kosongkan jika tidak ingin mengubah)' : '' }}
            <input type="password" name="password" @if(!$pengguna->exists) required @endif>
        </label>
        <label>Konfirmasi Kata Sandi
            <input type="password" name="password_confirmation" @if(!$pengguna->exists) required @endif>
        </label>

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
@endsection
