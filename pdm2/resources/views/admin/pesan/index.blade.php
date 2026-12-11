@extends('layouts.admin')

@section('title', 'Pesan Masuk | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Pesan Masuk</h2>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pengirim atau isi pesan...">
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pengirim</th>
                <th>Keperluan</th>
                <th>Pesan</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesan as $p)
                <tr>
                    <td style="white-space:nowrap">{{ $p->created_at->translatedFormat('d M Y H:i') }}</td>
                    <td><b>{{ $p->nama }}</b></td>
                    <td><span class="tag">{{ $p->keperluan }}</span></td>
                    <td>{{ $p->pesan }}</td>
                    <td><span class="bd {{ $p->dibaca ? 'selesai' : 'diproses' }}">{{ $p->dibaca ? 'Dibaca' : 'Baru' }}</span></td>
                    <td class="ac">
                        @if(!$p->dibaca)
                            <form method="POST" action="{{ route('admin.pesan.baca', $p) }}" style="display:inline">
                                @csrf @method('PATCH')
                                <button type="submit">Tandai dibaca</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.pesan.destroy', $p) }}" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" data-d data-confirm="Hapus pesan ini?">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada pesan masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $pesan->links('pagination::simple-default') }}</div>
@endsection
