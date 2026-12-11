@extends('layouts.admin')

@section('title', 'Surat Masuk & Keluar | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Surat Masuk &amp; Keluar</h2>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a href="{{ route('admin.surat.create', ['jenis' => 'masuk']) }}" class="btn o">+ Surat Masuk</a>
        <a href="{{ route('admin.surat.create', ['jenis' => 'keluar']) }}" class="btn">+ Surat Keluar</a>
    </div>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor surat, perihal, atau asal/tujuan...">
    <select name="jenis" style="width:auto" onchange="this.form.submit()">
        <option value="">Semua Jenis</option>
        <option value="masuk" @selected(request('jenis') === 'masuk')>Masuk</option>
        <option value="keluar" @selected(request('jenis') === 'keluar')>Keluar</option>
    </select>
    <select name="status" style="width:auto" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="Diproses" @selected(request('status') === 'Diproses')>Diproses</option>
        <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
    </select>
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Jenis</th>
                <th>Nomor Surat</th>
                <th>Tanggal</th>
                <th>Perihal</th>
                <th>Asal / Tujuan</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($surat as $s)
                <tr>
                    <td><span class="tag">{{ ucfirst($s->jenis) }}</span></td>
                    <td><b>{{ $s->nomor_surat }}</b></td>
                    <td>{{ $s->tanggal->translatedFormat('d M Y') }}</td>
                    <td>{{ $s->perihal }}</td>
                    <td>{{ $s->asal_tujuan }}</td>
                    <td><span class="bd {{ strtolower($s->status) }}">{{ $s->status }}</span></td>
                    <td class="ac">
                        @if($s->file_path)
                            <a href="{{ asset('storage/' . $s->file_path) }}" target="_blank">PDF</a>
                        @endif
                        <a href="{{ route('admin.surat.cetak', $s) }}" target="_blank">Cetak</a>
                        <a href="{{ route('admin.surat.edit', $s) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.surat.destroy', $s) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-d data-confirm="Hapus surat {{ $s->nomor_surat }}?">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada data surat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $surat->links('pagination::simple-default') }}</div>
@endsection
