@extends('layouts.admin')

@section('title', ($cabang->exists ? 'Ubah' : 'Tambah') . ' Cabang | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>{{ $cabang->exists ? 'Ubah' : 'Tambah' }} Cabang</h2>
    <a href="{{ route('admin.cabang.index') }}" class="btn o">← Kembali</a>
</div>

<div class="card" style="max-width:560px">
    <form method="POST" action="{{ $cabang->exists ? route('admin.cabang.update', $cabang) : route('admin.cabang.store') }}">
        @csrf
        @if($cabang->exists) @method('PUT') @endif

        <label>Nama Cabang <input name="nama" value="{{ old('nama', $cabang->nama) }}" required></label>
        <label>Kecamatan <input name="kecamatan" value="{{ old('kecamatan', $cabang->kecamatan) }}" required></label>
        <label>Ketua <input name="ketua" value="{{ old('ketua', $cabang->ketua) }}" required></label>
        <label>Alamat <input name="alamat" value="{{ old('alamat', $cabang->alamat) }}"></label>
        <label>Telepon <input name="telepon" value="{{ old('telepon', $cabang->telepon) }}"></label>

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
@endsection
