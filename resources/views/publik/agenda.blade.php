@extends('layouts.app')

@section('title', 'Agenda Kegiatan | PDM Tebo')

@section('content')
<section class="alt" style="min-height:72vh;padding-top:56px">
    <div class="w">
        <h2>Agenda kegiatan</h2>
        <p class="lead">Kegiatan terdekat Pimpinan Daerah, majelis, dan cabang.</p>

        @forelse($kegiatan as $k)
            <div class="ag">
                <div class="dt">
                    {{ $k->tanggal_mulai->format('d') }}
                    <small>{{ $k->tanggal_mulai->translatedFormat('M') }}</small>
                </div>
                <div>
                    <b>{{ $k->judul }}</b>
                    <span class="bd {{ strtolower($k->status) }}">{{ $k->status }}</span>
                    <br>
                    <span style="color:var(--mu);font-size:14px">
                        {{ $k->lokasi }} · {{ $k->penyelenggara }}
                    </span>
                    @if($k->deskripsi)
                        <p style="margin:4px 0 0;font-size:13px;color:var(--mu)">{{ $k->deskripsi }}</p>
                    @endif
                </div>
            </div>
        @empty
            <p class="note">Belum ada agenda kegiatan yang dijadwalkan.</p>
        @endforelse
    </div>
</section>
@endsection
