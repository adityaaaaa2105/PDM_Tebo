@extends('layouts.admin')

@section('title', ($amalUsaha->exists ? 'Ubah' : 'Tambah') . ' Amal Usaha | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>{{ $amalUsaha->exists ? 'Ubah' : 'Tambah' }} Amal Usaha</h2>
    <a href="{{ route('admin.amal-usaha.index') }}" class="btn o">← Kembali</a>
</div>

<div class="card" style="max-width:560px">
    <form method="POST" action="{{ $amalUsaha->exists ? route('admin.amal-usaha.update', $amalUsaha) : route('admin.amal-usaha.store') }}" enctype="multipart/form-data">
        @csrf
        @if($amalUsaha->exists) @method('PUT') @endif

        <label>Nama AUM <input name="nama" value="{{ old('nama', $amalUsaha->nama) }}" required></label>
        <label>Kategori
            <select name="kategori" required>
                @foreach(['pendidikan', 'kesehatan', 'sosial', 'ekonomi'] as $kat)
                    <option value="{{ $kat }}" @selected(old('kategori', $amalUsaha->kategori) === $kat)>{{ ucfirst($kat) }}</option>
                @endforeach
            </select>
        </label>
        <label>Pimpinan <input name="pimpinan" value="{{ old('pimpinan', $amalUsaha->pimpinan) }}"></label>
        <label>Kontak <input name="kontak" value="{{ old('kontak', $amalUsaha->kontak) }}"></label>
        <label>Alamat <input name="alamat" value="{{ old('alamat', $amalUsaha->alamat) }}"></label>
        <label>Deskripsi <textarea name="deskripsi" rows="3">{{ old('deskripsi', $amalUsaha->deskripsi) }}</textarea></label>
        <label>Foto (JPG/PNG, maks 2MB)
            <input type="file" name="foto" accept="image/*">
            @if($amalUsaha->foto)
                <img src="{{ asset('storage/' . $amalUsaha->foto) }}" alt="" style="max-width:160px;border-radius:8px;margin-top:6px">
            @endif
        </label>

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
@endsection
