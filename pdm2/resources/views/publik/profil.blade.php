@extends('layouts.app')

@section('title', 'Profil | PDM Tebo')

@section('content')
<section style="min-height:72vh;padding-top:56px">
    <div class="w">
        <h2>Profil persyarikatan</h2>
        <p class="lead">{{ $pengaturan['profil'] ?? 'Muhammadiyah adalah gerakan Islam, dakwah amar makruf nahi munkar, dan tajdid yang berdiri sejak 1912.' }}</p>

        <div class="g2">
            <div class="card">
                <h3>Visi</h3>
                <p style="font-size:16px;color:var(--tx)">{{ $pengaturan['visi'] ?? '-' }}</p>
            </div>
            <div class="card">
                <h3>Misi</h3>
                <ol class="misi">
                    @foreach(explode("\n", $pengaturan['misi'] ?? '') as $misiItem)
                        @if(trim($misiItem))
                            <li>{{ trim($misiItem) }}</li>
                        @endif
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>
@endsection
