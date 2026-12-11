@extends('layouts.admin')

@section('title', ($berita->exists ? 'Ubah' : 'Tulis') . ' Berita | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>{{ $berita->exists ? 'Ubah' : 'Tulis' }} Berita</h2>
    <a href="{{ route('admin.berita.index') }}" class="btn o">← Kembali</a>
</div>

<div class="card" style="max-width:720px">
    <form method="POST" action="{{ $berita->exists ? route('admin.berita.update', $berita) : route('admin.berita.store') }}" enctype="multipart/form-data">
        @csrf
        @if($berita->exists) @method('PUT') @endif

        <label>Judul <input name="judul" value="{{ old('judul', $berita->judul) }}" required></label>
        <div class="g2" style="gap:12px">
            <label>Kategori <input name="kategori" value="{{ old('kategori', $berita->kategori) }}" placeholder="Contoh: Kajian, Pendidikan, Sosial" required></label>
            <label>Status
                <select name="status" required>
                    <option value="draft" @selected(old('status', $berita->status ?? 'draft') === 'draft')>Draft</option>
                    <option value="terbit" @selected(old('status', $berita->status) === 'terbit')>Terbit</option>
                </select>
            </label>
        </div>
        <label>Ringkasan <textarea name="ringkasan" rows="2">{{ old('ringkasan', $berita->ringkasan) }}</textarea></label>
        <label>Isi Berita <textarea name="isi" rows="10" required>{{ old('isi', $berita->isi) }}</textarea></label>
        <label>Gambar (JPG/PNG, maks 2MB)
            <input type="file" name="gambar" accept="image/*">
            @if($berita->gambar)
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="" style="max-width:200px;border-radius:8px;margin-top:6px">
            @endif
        </label>

        <button type="submit" class="btn">Simpan</button>
    </form>
</div>
@endsection
