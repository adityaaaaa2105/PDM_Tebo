@extends('layouts.admin')

@section('title', ($kegiatan->exists ? 'Ubah' : 'Tambah') . ' Kegiatan | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>{{ $kegiatan->exists ? 'Ubah' : 'Tambah' }} Kegiatan</h2>
    <a href="{{ route('admin.kegiatan.index') }}" class="btn o">← Kembali</a>
</div>

<div class="card" style="max-width:640px">
    <form method="POST" action="{{ $kegiatan->exists ? route('admin.kegiatan.update', $kegiatan) : route('admin.kegiatan.store') }}" enctype="multipart/form-data">
        @csrf
        @if($kegiatan->exists) @method('PUT') @endif

        <label>Judul Kegiatan <input name="judul" value="{{ old('judul', $kegiatan->judul) }}" required></label>
        <div class="g2" style="gap:12px">
            <label>Tanggal Mulai <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai?->format('Y-m-d')) }}" required></label>
            <label>Tanggal Selesai <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai?->format('Y-m-d')) }}"></label>
        </div>
        <label>Lokasi <input name="lokasi" value="{{ old('lokasi', $kegiatan->lokasi) }}" required></label>
        <label>Penyelenggara (Majelis/Lembaga/Ortom)
            <select name="majelis_id">
                <option value="">Pimpinan Daerah</option>
                @foreach($majelis as $m)
                    <option value="{{ $m->id }}" @selected(old('majelis_id', $kegiatan->majelis_id) == $m->id)>{{ $m->nama }}</option>
                @endforeach
            </select>
        </label>
        <label>Status
            <select name="status" required>
                @foreach(['Rencana', 'Berlangsung', 'Selesai'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $kegiatan->status ?? 'Rencana') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </label>
        <label>Deskripsi <textarea name="deskripsi" rows="4">{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea></label>
        <label>Lampiran Dokumentasi (JPG/PNG/PDF, maks 5MB per file)
            <input type="file" name="lampiran[]" multiple accept="image/*,.pdf">
        </label>

        <button type="submit" class="btn">Simpan</button>
    </form>

    @if($kegiatan->exists && $kegiatan->lampiran->count())
        <div style="margin-top:20px;border-top:1px solid var(--ln);padding-top:14px">
            <h3>Lampiran Tersimpan</h3>
            @foreach($kegiatan->lampiran as $lamp)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0">
                    <a href="{{ asset('storage/' . $lamp->path) }}" target="_blank">{{ $lamp->nama_file }}</a>
                    <form method="POST" action="{{ route('admin.kegiatan.hapus-lampiran', $lamp) }}" style="margin:0">
                        @csrf @method('DELETE')
                        <button type="submit" style="background:none;border:0;color:#d2503f;cursor:pointer" data-confirm="Hapus lampiran ini?">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
