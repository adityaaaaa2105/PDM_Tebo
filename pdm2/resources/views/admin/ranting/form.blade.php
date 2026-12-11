@extends('layouts.admin')

@section('title', ($ranting->exists ? 'Ubah' : 'Tambah') . ' Ranting | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>{{ $ranting->exists ? 'Ubah' : 'Tambah' }} Ranting</h2>
    <a href="{{ route('admin.ranting.index') }}" class="btn o">← Kembali</a>
</div>

<div class="card" style="max-width:560px">
    <form method="POST" action="{{ $ranting->exists ? route('admin.ranting.update', $ranting) : route('admin.ranting.store') }}">
        @csrf
        @if($ranting->exists) @method('PUT') @endif

        <label>Cabang
            <select name="cabang_id" required>
                <option value="">-- Pilih Cabang --</option>
                @foreach($semuaCabang as $c)
                    <option value="{{ $c->id }}" @selected(old('cabang_id', $ranting->cabang_id) == $c->id)>{{ $c->nama }}</option>
                @endforeach
            </select>
        </label>
        <label>Nama Ranting <input name="nama" value="{{ old('nama', $ranting->nama) }}" required></label>
        <label>Ketua <input name="ketua" value="{{ old('ketua', $ranting->ketua) }}" required></label>

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
@endsection
