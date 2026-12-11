@extends('layouts.app')

@section('title', 'Pimpinan Daerah | PDM Tebo')

@section('content')
<section class="alt" style="min-height:72vh;padding-top:56px">
    <div class="w">
        <h2>Pimpinan Daerah</h2>
        <p class="lead">Susunan Pimpinan Daerah Muhammadiyah Tebo periode berjalan.</p>

        <div class="pimp">
            @forelse($pimpinan as $p)
                <div class="card">
                    <div class="av">
                        @if($p->foto)
                            <img src="{{ asset('storage/' . $p->foto) }}" alt="{{ $p->nama }}">
                        @else
                            {{ $p->initial }}
                        @endif
                    </div>
                    <b>{{ $p->nama }}</b><br>
                    <span style="color:var(--mu);font-size:14px">{{ $p->jabatan }}</span>
                </div>
            @empty
                <p class="note">Belum ada data pimpinan aktif.</p>
            @endforelse
        </div>

        <p class="note">Data pimpinan dikelola dari Sistem Informasi (menu Sistem, modul Pimpinan) dan tampil otomatis di halaman ini.</p>
    </div>
</section>
@endsection
