@extends('layouts.admin')

@section('title', 'Majelis, Lembaga & Ortom | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Majelis, Lembaga &amp; Ortom</h2>
    <a href="{{ route('admin.majelis.create') }}" class="btn">+ Tambah Data</a>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama...">
    <select name="jenis" style="width:auto" onchange="this.form.submit()">
        <option value="">Semua Jenis</option>
        <option value="majelis" @selected(request('jenis') === 'majelis')>Majelis</option>
        <option value="lembaga" @selected(request('jenis') === 'lembaga')>Lembaga</option>
        <option value="ortom" @selected(request('jenis') === 'ortom')>Ortom</option>
    </select>
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Urutan</th>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Ketua</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($majelis as $m)
                <tr>
                    <td>{{ $m->urutan }}</td>
                    <td><b>{{ $m->nama }}</b></td>
                    <td><span class="tag">{{ ucfirst($m->jenis) }}</span></td>
                    <td>{{ $m->ketua ?? '-' }}</td>
                    <td class="ac">
                        <a href="{{ route('admin.majelis.edit', $m) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.majelis.destroy', $m) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-d data-confirm="Hapus {{ $m->nama }}?">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $majelis->links('pagination::simple-default') }}</div>
@endsection
