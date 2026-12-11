@extends('layouts.admin')

@section('title', 'Cabang | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Data Cabang</h2>
    <a href="{{ route('admin.cabang.create') }}" class="btn">+ Tambah Cabang</a>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama cabang atau kecamatan...">
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Nama Cabang</th>
                <th>Kecamatan</th>
                <th>Ketua</th>
                <th>Ranting</th>
                <th>Anggota</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($cabang as $c)
                <tr>
                    <td><b>{{ $c->nama }}</b></td>
                    <td>{{ $c->kecamatan }}</td>
                    <td>{{ $c->ketua }}</td>
                    <td>{{ $c->ranting_count }}</td>
                    <td>{{ $c->jumlah_anggota }}</td>
                    <td class="ac">
                        <a href="{{ route('admin.cabang.edit', $c) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.cabang.destroy', $c) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-d data-confirm="Hapus cabang {{ $c->nama }}?">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data cabang.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $cabang->links('pagination::simple-default') }}</div>
@endsection
