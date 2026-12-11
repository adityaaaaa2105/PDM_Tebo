@extends('layouts.admin')

@section('title', 'Pengguna | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Pengguna &amp; Peran</h2>
    <a href="{{ route('admin.pengguna.create') }}" class="btn">+ Tambah Pengguna</a>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email...">
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Peran</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengguna as $u)
                <tr>
                    <td><b>{{ $u->name }}</b></td>
                    <td>{{ $u->email }}</td>
                    <td><span class="tag">{{ ucfirst($u->role) }}</span></td>
                    <td class="ac">
                        <a href="{{ route('admin.pengguna.edit', $u) }}">Ubah</a>
                        @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" style="display:inline">
                                @csrf @method('DELETE')
                                <button type="submit" data-d data-confirm="Hapus pengguna {{ $u->name }}?">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada pengguna.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $pengguna->links('pagination::simple-default') }}</div>
@endsection
