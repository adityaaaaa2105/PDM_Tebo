@extends('layouts.app')

@section('title', $berita->judul . ' | PDM Tebo')

@section('content')
<section style="min-height:72vh;padding-top:56px">
    <div class="w">
        <div class="berita-detail">
            <a href="{{ route('berita.index') }}" style="color:var(--g);text-decoration:none;font-size:14px"><i class="fa-solid fa-arrow-left"></i> Kembali ke Berita</a>
            <div style="margin-top:16px">
                <span class="tag">{{ $berita->kategori }}</span>
                <h1>{{ $berita->judul }}</h1>
                <div class="berita-meta">
                    <span><i class="fa-regular fa-calendar"></i> {{ $berita->published_at?->translatedFormat('d F Y') }}</span>
                    <span><i class="fa-solid fa-pen-nib"></i> {{ $berita->user?->name ?? 'Redaksi PDM Tebo' }}</span>
                </div>
            </div>

            @if($berita->gambar)
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}">
            @endif

            <div style="margin-top:20px">
                {!! nl2br(e($berita->isi)) !!}
            </div>
        </div>

        @if($terkait->count())
            <div style="margin-top:56px;border-top:1px solid var(--ln);padding-top:32px">
                <h3>Berita Terkait</h3>
                <div class="grid">
                    @foreach($terkait as $t)
                        <a href="{{ route('berita.show', $t->slug) }}" class="card" style="text-decoration:none">
                            <span class="tag">{{ $t->kategori }}</span>
                            <h3>{{ $t->judul }}</h3>
                            <p style="font-size:12px">{{ $t->published_at?->translatedFormat('d F Y') }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
