@extends('layouts.admin')

@section('title', 'Pimpinan | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Data Pimpinan</h2>
    <a href="{{ route('admin.pimpinan.create') }}" class="btn">+ Tambah Pimpinan</a>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau jabatan...">
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Urutan</th>
                <th>Foto</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Periode</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($pimpinan as $p)
                <tr>
                    <td>{{ $p->urutan }}</td>
                    <td>
                        @if($p->foto)
                            <img src="{{ asset('storage/' . $p->foto) }}" alt="" style="width:36px;height:36px;border-radius:50%;object-fit:cover">
                        @else
                            <span class="bd">{{ $p->initial }}</span>
                        @endif
                    </td>
                    <td><b>{{ $p->nama }}</b></td>
                    <td>{{ $p->jabatan }}</td>
                    <td>{{ $p->periode ?? '-' }}</td>
                    <td><span class="bd {{ $p->aktif ? 'terbit' : 'draft' }}">{{ $p->aktif ? 'Aktif' : 'Non-aktif' }}</span></td>
                    <td class="ac">
                        <a href="{{ route('admin.pimpinan.edit', $p) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.pimpinan.destroy', $p) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-d data-confirm="Hapus pimpinan {{ $p->nama }}?">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data pimpinan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $pimpinan->links('pagination::simple-default') }}</div>
@endsection
