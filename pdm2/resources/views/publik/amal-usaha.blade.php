@extends('layouts.app')

@section('title', 'Amal Usaha Muhammadiyah | PDM Tebo')

@section('content')
<section class="alt" style="min-height:72vh;padding-top:56px">
    <div class="w">
        <h2>Amal usaha Muhammadiyah</h2>
        <p class="lead">Sekolah, layanan kesehatan, panti, dan lembaga sosial yang melayani masyarakat Tebo.</p>

        <div class="tabs">
            @foreach($kategoris as $kat)
                <a href="{{ route('amal-usaha', ['kategori' => $kat]) }}"
                   class="tab {{ $kategori === $kat ? 'active' : '' }}"
                   style="text-decoration:none"
                   aria-pressed="{{ $kategori === $kat ? 'true' : 'false' }}">
                    {{ ucfirst($kat) }}
                </a>
            @endforeach
        </div>

        <div class="grid">
            @forelse($amalUsaha as $aum)
                <div class="card" style="{{ $aum->foto ? 'padding:0;overflow:hidden' : '' }}">
                    @if($aum->foto)
                        <img src="{{ asset('storage/' . $aum->foto) }}" alt="{{ $aum->nama }}">
                    @endif
                    <div class="{{ $aum->foto ? 'card-body' : '' }}">
                        <span class="tag">{{ ucfirst($aum->kategori) }}</span>
                        <h3>{{ $aum->nama }}</h3>
                        <p>{{ $aum->deskripsi }}</p>
                        @if($aum->alamat)
                            <p style="margin-top:8px;font-size:12px"><i class="fa-solid fa-location-dot"></i> {{ $aum->alamat }}</p>
                        @endif
                        @if($aum->pimpinan)
                            <p style="font-size:12px"><i class="fa-solid fa-user"></i> {{ $aum->pimpinan }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="note">Belum ada data amal usaha pada kategori ini.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
