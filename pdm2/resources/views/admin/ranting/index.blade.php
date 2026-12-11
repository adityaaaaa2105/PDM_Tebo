@extends('layouts.admin')

@section('title', 'Ranting | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Data Ranting</h2>
    <a href="{{ route('admin.ranting.create') }}" class="btn">+ Tambah Ranting</a>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama ranting...">
    <select name="cabang_id" style="width:auto" onchange="this.form.submit()">
        <option value="">Semua Cabang</option>
        @foreach($semuaCabang as $c)
            <option value="{{ $c->id }}" @selected(request('cabang_id') == $c->id)>{{ $c->nama }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Nama Ranting</th>
                <th>Cabang</th>
                <th>Ketua</th>
                <th>Anggota</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($ranting as $r)
                <tr>
                    <td><b>{{ $r->nama }}</b></td>
                    <td>{{ $r->cabang->nama }}</td>
                    <td>{{ $r->ketua }}</td>
                    <td>{{ $r->anggota_count }}</td>
                    <td class="ac">
                        <a href="{{ route('admin.ranting.edit', $r) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.ranting.destroy', $r) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-d data-confirm="Hapus ranting {{ $r->nama }}?">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data ranting.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $ranting->links('pagination::simple-default') }}</div>
@endsection
