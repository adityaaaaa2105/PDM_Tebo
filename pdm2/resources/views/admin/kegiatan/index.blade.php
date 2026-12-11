@extends('layouts.admin')

@section('title', 'Kegiatan | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Data Kegiatan</h2>
    <a href="{{ route('admin.kegiatan.create') }}" class="btn">+ Tambah Kegiatan</a>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau lokasi...">
    <select name="status" style="width:auto" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        @foreach(['Rencana', 'Berlangsung', 'Selesai'] as $st)
            <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Judul</th>
                <th>Lokasi</th>
                <th>Penyelenggara</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($kegiatan as $k)
                <tr>
                    <td>{{ $k->tanggal_mulai->translatedFormat('d M Y') }}</td>
                    <td><b>{{ $k->judul }}</b></td>
                    <td>{{ $k->lokasi }}</td>
                    <td>{{ $k->penyelenggara }}</td>
                    <td><span class="bd {{ strtolower($k->status) }}">{{ $k->status }}</span></td>
                    <td class="ac">
                        <a href="{{ route('admin.kegiatan.edit', $k) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.kegiatan.destroy', $k) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-d data-confirm="Hapus kegiatan {{ $k->judul }}?">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data kegiatan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $kegiatan->links('pagination::simple-default') }}</div>
@endsection
