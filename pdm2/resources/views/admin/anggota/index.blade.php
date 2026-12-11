@extends('layouts.admin')

@section('title', 'Anggota | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Data Anggota</h2>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <button type="button" class="btn o" onclick="document.getElementById('importDialog').showModal()">Impor CSV</button>
        <a href="{{ route('admin.anggota.create') }}" class="btn">+ Tambah Anggota</a>
    </div>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau NBM...">
    <select name="ranting_id" style="width:auto" onchange="this.form.submit()">
        <option value="">Semua Ranting</option>
        @foreach($semuaRanting as $r)
            <option value="{{ $r->id }}" @selected(request('ranting_id') == $r->id)>{{ $r->nama }} ({{ $r->cabang->nama }})</option>
        @endforeach
    </select>
    <select name="status" style="width:auto" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
        <option value="non-aktif" @selected(request('status') === 'non-aktif')>Non-aktif</option>
    </select>
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>NBM</th>
                <th>Nama</th>
                <th>L/P</th>
                <th>Ranting</th>
                <th>Telepon</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($anggota as $a)
                <tr>
                    <td>{{ $a->nbm ?? '-' }}</td>
                    <td><b>{{ $a->nama }}</b></td>
                    <td>{{ $a->jenis_kelamin }}</td>
                    <td>{{ $a->ranting?->nama ?? '-' }}</td>
                    <td>{{ $a->telepon ?? '-' }}</td>
                    <td><span class="bd {{ $a->status === 'aktif' ? 'terbit' : 'draft' }}">{{ ucfirst($a->status) }}</span></td>
                    <td class="ac">
                        <a href="{{ route('admin.anggota.edit', $a) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.anggota.destroy', $a) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-d data-confirm="Hapus anggota {{ $a->nama }}?">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data anggota.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $anggota->links('pagination::simple-default') }}</div>

<dialog id="importDialog">
    <h3>Impor Anggota dari CSV</h3>
    <p style="font-size:13px;color:var(--mu)">Format header CSV: <code>ranting_id,nama,jenis_kelamin,nbm,status</code></p>
    <form method="POST" action="{{ route('admin.anggota.import') }}" enctype="multipart/form-data">
        @csrf
        <label>Pilih File CSV <input type="file" name="file" accept=".csv,.txt" required></label>
        <div style="display:flex;gap:8px;justify-content:flex-end">
            <button type="button" class="btn o" onclick="document.getElementById('importDialog').close()">Batal</button>
            <button type="submit" class="btn">Impor</button>
        </div>
    </form>
</dialog>
@endsection
