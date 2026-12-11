@extends('layouts.admin')

@section('title', 'Berita & Kajian | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Berita &amp; Kajian</h2>
    <a href="{{ route('admin.berita.create') }}" class="btn">+ Tulis Berita</a>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau kategori...">
    <select name="status" style="width:auto" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        <option value="terbit" @selected(request('status') === 'terbit')>Terbit</option>
    </select>
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Status</th>
                <th>Tanggal Terbit</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($berita as $b)
                <tr>
                    <td><b>{{ $b->judul }}</b></td>
                    <td><span class="tag">{{ $b->kategori }}</span></td>
                    <td>{{ $b->user?->name ?? '-' }}</td>
                    <td><span class="bd {{ $b->status }}">{{ ucfirst($b->status) }}</span></td>
                    <td>{{ $b->published_at?->translatedFormat('d M Y') ?? '-' }}</td>
                    <td class="ac">
                        @if($b->status === 'terbit')
                            <a href="{{ route('berita.show', $b->slug) }}" target="_blank">Lihat</a>
                        @endif
                        <a href="{{ route('admin.berita.edit', $b) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.berita.destroy', $b) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-d data-confirm="Hapus berita {{ $b->judul }}?">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data berita.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $berita->links('pagination::simple-default') }}</div>
@endsection
