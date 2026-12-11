@extends('layouts.admin')

@section('title', 'Log Aktivitas | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Log Aktivitas</h2>
</div>

<form method="GET" class="tb">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari keterangan atau tabel...">
    <button type="submit" class="btn o">Cari</button>
</form>

<div class="card" style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Pengguna</th>
                <th>Aksi</th>
                <th>Tabel</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td style="white-space:nowrap">{{ $log->created_at->translatedFormat('d M Y H:i') }}</td>
                    <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                    <td><span class="tag">{{ $log->aksi }}</span></td>
                    <td><code>{{ $log->tabel }}</code></td>
                    <td>{{ $log->keterangan }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada log aktivitas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">{{ $logs->links('pagination::simple-default') }}</div>
@endsection
