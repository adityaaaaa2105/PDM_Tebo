@extends('layouts.admin')

@section('title', 'Dashboard | Panel Admin PDM Tebo')

@section('content')
<div class="bar">
    <h2>Dashboard</h2>
    <span style="color:var(--mu);font-size:14px">Selamat datang, <b>{{ auth()->user()->name }}</b></span>
</div>

<div class="dsh">
    <div class="card"><b>{{ $stats['cabang'] }}</b><p>Cabang</p></div>
    <div class="card"><b>{{ $stats['ranting'] }}</b><p>Ranting</p></div>
    <div class="card"><b>{{ $stats['anggota'] }}</b><p>Anggota</p></div>
    <div class="card"><b>{{ $stats['kegiatan'] }}</b><p>Kegiatan</p></div>
    <div class="card"><b>{{ $stats['surat_diproses'] }}</b><p>Surat diproses</p></div>
    <div class="card"><b>{{ $stats['berita_terbit'] }}</b><p>Berita terbit</p></div>
    <div class="card"><b>{{ $stats['pesan_baru'] }}</b><p>Pesan baru</p></div>
</div>

<div class="g2" style="margin-bottom:24px">
    <div class="card">
        <h3>Kegiatan mendatang</h3>
        @forelse($kegiatanMendatang as $k)
            <p style="margin-bottom:8px">
                <b>{{ $k->tanggal_mulai->translatedFormat('d M Y') }}</b> · {{ $k->judul }}
                <span class="bd {{ strtolower($k->status) }}">{{ $k->status }}</span>
            </p>
        @empty
            <p>Belum ada kegiatan mendatang.</p>
        @endforelse
    </div>

    <div class="card">
        <h3>Surat terbaru</h3>
        @forelse($suratTerbaru as $s)
            <p style="margin-bottom:8px">
                <b>{{ $s->nomor_surat }}</b> · {{ $s->perihal }}
                <span class="bd {{ strtolower($s->status) }}">{{ $s->status }}</span>
            </p>
        @empty
            <p>Belum ada surat.</p>
        @endforelse
    </div>
</div>
@endsection
