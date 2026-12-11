@extends('layouts.admin')

@section('title', ($anggota->exists ? 'Ubah' : 'Tambah') . ' Anggota | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>{{ $anggota->exists ? 'Ubah' : 'Tambah' }} Anggota</h2>
    <a href="{{ route('admin.anggota.index') }}" class="btn o">← Kembali</a>
</div>

<div class="card" style="max-width:560px">
    <form method="POST" action="{{ $anggota->exists ? route('admin.anggota.update', $anggota) : route('admin.anggota.store') }}">
        @csrf
        @if($anggota->exists) @method('PUT') @endif

        <label>Ranting
            <select name="ranting_id" required>
                <option value="">-- Pilih Ranting --</option>
                @foreach($semuaRanting as $r)
                    <option value="{{ $r->id }}" @selected(old('ranting_id', $anggota->ranting_id) == $r->id)>{{ $r->nama }} ({{ $r->cabang->nama }})</option>
                @endforeach
            </select>
        </label>
        <label>NBM (Opsional) <input name="nbm" value="{{ old('nbm', $anggota->nbm) }}"></label>
        <label>Nama Lengkap <input name="nama" value="{{ old('nama', $anggota->nama) }}" required></label>
        <label>Jenis Kelamin
            <select name="jenis_kelamin" required>
                <option value="L" @selected(old('jenis_kelamin', $anggota->jenis_kelamin) === 'L')>Laki-laki</option>
                <option value="P" @selected(old('jenis_kelamin', $anggota->jenis_kelamin) === 'P')>Perempuan</option>
            </select>
        </label>
        <label>Tanggal Lahir <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $anggota->tanggal_lahir?->format('Y-m-d')) }}"></label>
        <label>Telepon <input name="telepon" value="{{ old('telepon', $anggota->telepon) }}"></label>
        <label>Status
            <select name="status" required>
                <option value="aktif" @selected(old('status', $anggota->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="non-aktif" @selected(old('status', $anggota->status) === 'non-aktif')>Non-aktif</option>
            </select>
        </label>

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
@endsection
