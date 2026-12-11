@extends('layouts.admin')

@section('title', ($pimpinan->exists ? 'Ubah' : 'Tambah') . ' Pimpinan | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>{{ $pimpinan->exists ? 'Ubah' : 'Tambah' }} Pimpinan</h2>
    <a href="{{ route('admin.pimpinan.index') }}" class="btn o">← Kembali</a>
</div>

<div class="card" style="max-width:560px">
    <form method="POST" action="{{ $pimpinan->exists ? route('admin.pimpinan.update', $pimpinan) : route('admin.pimpinan.store') }}" enctype="multipart/form-data">
        @csrf
        @if($pimpinan->exists) @method('PUT') @endif

        <label>Nama <input name="nama" value="{{ old('nama', $pimpinan->nama) }}" required></label>
        <label>Jabatan
            <select name="jabatan" required>
                @foreach([
                    'Ketua',
                    'Sekretaris',
                    'Bendahara',
                    "Ketua Majelis Tarjih, Tajdid, Tabligh, Dan Da'wah",
                    'Ketua Majlis Didasmen Seni Budaya Dan olahraga',
                    "Ketua Majlis Pendidikan Kader Dan Da'wah Khusus",
                    'Majelis Pustaka, Informasi, Hikmah, Dan Kebijakan Publik',
                    'Majelis Pembinaan Cabang Dan Ranting',
                    'Majelis Ekonomi Dan Kewirausahaan',
                ] as $jab)
                    <option value="{{ $jab }}" @selected(old('jabatan', $pimpinan->jabatan) === $jab)>{{ $jab }}</option>
                @endforeach
            </select>
        </label>
        <label>Periode <input name="periode" value="{{ old('periode', $pimpinan->periode ?? '2022 - 2027') }}"></label>
        <label>Urutan Tampil <input type="number" name="urutan" value="{{ old('urutan', $pimpinan->urutan ?? 0) }}" min="0"></label>
        <label>Foto (JPG/PNG, maks 2MB)
            <input type="file" name="foto" accept="image/*">
            @if($pimpinan->foto)
                <img src="{{ asset('storage/' . $pimpinan->foto) }}" alt="" style="width:64px;height:64px;border-radius:50%;object-fit:cover;margin-top:6px">
            @endif
        </label>
        <label style="display:flex;align-items:center;gap:8px;font-weight:400">
            <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $pimpinan->exists ? $pimpinan->aktif : true)) style="width:auto">
            Aktif ditampilkan di halaman publik
        </label>

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
@endsection
