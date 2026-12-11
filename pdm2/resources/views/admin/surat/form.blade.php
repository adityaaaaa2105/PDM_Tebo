@extends('layouts.admin')

@section('title', ($surat->exists ? 'Ubah' : 'Tambah') . ' Surat | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>{{ $surat->exists ? 'Ubah' : 'Tambah' }} Surat</h2>
    <a href="{{ route('admin.surat.index') }}" class="btn o">← Kembali</a>
</div>

<div class="card" style="max-width:640px">
    <form method="POST" action="{{ $surat->exists ? route('admin.surat.update', $surat) : route('admin.surat.store') }}" enctype="multipart/form-data">
        @csrf
        @if($surat->exists) @method('PUT') @endif

        <div class="g2" style="gap:12px">
            <label>Jenis Surat
                <select name="jenis" required>
                    <option value="masuk" @selected(old('jenis', $surat->jenis) === 'masuk')>Surat Masuk</option>
                    <option value="keluar" @selected(old('jenis', $surat->jenis) === 'keluar')>Surat Keluar</option>
                </select>
            </label>
            <label>Tanggal <input type="date" name="tanggal" value="{{ old('tanggal', $surat->tanggal?->format('Y-m-d')) }}" required></label>
        </div>

        <label>Nomor Surat <input name="nomor_surat" value="{{ old('nomor_surat', $surat->nomor_surat) }}" required></label>
        <label>Perihal <input name="perihal" value="{{ old('perihal', $surat->perihal) }}" required></label>
        <label>Asal / Tujuan <input name="asal_tujuan" value="{{ old('asal_tujuan', $surat->asal_tujuan) }}" required></label>
        <label>Ringkasan <textarea name="ringkasan" rows="3">{{ old('ringkasan', $surat->ringkasan) }}</textarea></label>
        <label>Disposisi <textarea name="disposisi" rows="2" placeholder="Catatan disposisi pimpinan...">{{ old('disposisi', $surat->disposisi) }}</textarea></label>
        <label>Status
            <select name="status" required>
                <option value="Diproses" @selected(old('status', $surat->status ?? 'Diproses') === 'Diproses')>Diproses</option>
                <option value="Selesai" @selected(old('status', $surat->status) === 'Selesai')>Selesai</option>
            </select>
        </label>
        <label>Lampiran PDF (maks 5MB)
            <input type="file" name="file" accept=".pdf">
            @if($surat->file_path)
                <a href="{{ asset('storage/' . $surat->file_path) }}" target="_blank" style="font-size:13px">Lihat PDF saat ini ↗</a>
            @endif
        </label>

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
@endsection
