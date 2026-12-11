@extends('layouts.admin')

@section('title', 'Amal Usaha | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Amal Usaha Muhammadiyah</h2>
    <a href="{{ route('admin.amal-usaha.create') }}" class="btn">+ Tambah AUM</a>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama AUM atau pimpinan...">
    <select name="kategori" style="width:auto" onchange="this.form.submit()">
        <option value="">Semua Kategori</option>
        @foreach(['pendidikan', 'kesehatan', 'sosial', 'ekonomi'] as $kat)
            <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ ucfirst($kat) }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Nama AUM</th>
                <th>Kategori</th>
                <th>Pimpinan</th>
                <th>Kontak</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($amalUsaha as $aum)
                <tr>
                    <td><b>{{ $aum->nama }}</b></td>
                    <td><span class="tag">{{ ucfirst($aum->kategori) }}</span></td>
                    <td>{{ $aum->pimpinan ?? '-' }}</td>
                    <td>{{ $aum->kontak ?? '-' }}</td>
                    <td class="ac">
                        <a href="{{ route('admin.amal-usaha.edit', $aum) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.amal-usaha.destroy', $aum) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-d data-confirm="Hapus {{ $aum->nama }}?">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data amal usaha.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $amalUsaha->links('pagination::simple-default') }}</div>
@endsection
