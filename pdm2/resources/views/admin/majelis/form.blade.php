@extends('layouts.admin')

@section('title', ($majelis->exists ? 'Ubah' : 'Tambah') . ' Majelis/Ortom | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>{{ $majelis->exists ? 'Ubah' : 'Tambah' }} Majelis / Lembaga / Ortom</h2>
    <a href="{{ route('admin.majelis.index') }}" class="btn o">← Kembali</a>
</div>

<div class="card" style="max-width:560px">
    <form method="POST" action="{{ $majelis->exists ? route('admin.majelis.update', $majelis) : route('admin.majelis.store') }}">
        @csrf
        @if($majelis->exists) @method('PUT') @endif

        <label>Jenis
            <select name="jenis" required>
                <option value="majelis" @selected(old('jenis', $majelis->jenis) === 'majelis')>Majelis</option>
                <option value="lembaga" @selected(old('jenis', $majelis->jenis) === 'lembaga')>Lembaga</option>
                <option value="ortom" @selected(old('jenis', $majelis->jenis) === 'ortom')>Organisasi Otonom (Ortom)</option>
            </select>
        </label>
        <label>Nama <input name="nama" value="{{ old('nama', $majelis->nama) }}" required></label>
        <label>Ketua <input name="ketua" value="{{ old('ketua', $majelis->ketua) }}"></label>
        <label>Deskripsi <textarea name="deskripsi" rows="3">{{ old('deskripsi', $majelis->deskripsi) }}</textarea></label>
        <label>Urutan Tampil <input type="number" name="urutan" value="{{ old('urutan', $majelis->urutan ?? 0) }}" min="0"></label>

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
@endsection
