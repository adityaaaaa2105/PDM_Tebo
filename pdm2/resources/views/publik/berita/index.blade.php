@extends('layouts.app')

@section('title', 'Berita & Kajian | PDM Tebo')

@section('content')
<section style="min-height:72vh;padding-top:56px">
    <div class="w">
        <h2>Berita dan kajian</h2>

        <form method="GET" action="{{ route('berita.index') }}" class="g2" style="grid-template-columns:2fr 1fr;margin-bottom:20px;gap:12px">
            <input name="q" type="search" value="{{ request('q') }}" placeholder="Cari berita..." aria-label="Cari berita">
            <div style="display:flex;gap:8px">
                <select name="kategori" aria-label="Kategori" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat }}" @selected(request('kategori') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn" style="padding:10px 16px">Cari</button>
            </div>
        </form>

        @if($berita->count())
            <div class="grid">
                @foreach($berita as $b)
                    <a href="{{ route('berita.show', $b->slug) }}" class="card" style="text-decoration:none;{{ $b->gambar ? 'padding:0;overflow:hidden' : '' }}">
                        @if($b->gambar)
                            <img src="{{ asset('storage/' . $b->gambar) }}" alt="{{ $b->judul }}">
                        @endif
                        <div class="{{ $b->gambar ? 'card-body' : '' }}">
                            <span class="tag">{{ $b->kategori }}</span>
                            <h3>{{ $b->judul }}</h3>
                            <p>{{ $b->ringkasan ?? Str::limit(strip_tags($b->isi), 100) }}</p>
                            <p style="margin-top:8px;font-size:12px">{{ $b->published_at?->translatedFormat('d F Y') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="pagination">
                {{ $berita->links('pagination::simple-default') }}
            </div>
        @else
            <p class="note">Tidak ada berita yang cocok. Ubah kata kunci atau kategori.</p>
        @endif
    </div>
</section>
@endsection
