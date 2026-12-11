@extends('layouts.app')

@section('title', 'Majelis, Lembaga & Ortom | PDM Tebo')

@section('content')
<section style="min-height:72vh;padding-top:56px">
    <div class="w">
        <h2>Majelis dan lembaga</h2>
        <p class="lead">Setiap majelis menjalankan program sesuai bidangnya.</p>

        <div class="tabs" data-tabs="majelis-tabs">
            <button type="button" class="tab active" aria-pressed="true" data-target="majelis">Majelis ({{ $majelis->count() }})</button>
            <button type="button" class="tab" aria-pressed="false" data-target="lembaga">Lembaga ({{ $lembaga->count() }})</button>
            <button type="button" class="tab" aria-pressed="false" data-target="ortom">Organisasi Otonom ({{ $ortom->count() }})</button>
        </div>

        <div data-tab-panel="majelis-tabs" data-value="majelis">
            <div class="grid">
                @forelse($majelis as $item)
                    <div class="card">
                        <h3>{{ $item->nama }}</h3>
                        <p>{{ $item->deskripsi }}</p>
                        @if($item->ketua)
                            <p style="margin-top:8px;font-size:12px">Ketua: <b>{{ $item->ketua }}</b></p>
                        @endif
                    </div>
                @empty
                    <p class="note">Belum ada data majelis.</p>
                @endforelse
            </div>
        </div>

        <div data-tab-panel="majelis-tabs" data-value="lembaga" hidden>
            <div class="grid">
                @forelse($lembaga as $item)
                    <div class="card">
                        <h3>{{ $item->nama }}</h3>
                        <p>{{ $item->deskripsi }}</p>
                        @if($item->ketua)
                            <p style="margin-top:8px;font-size:12px">Ketua: <b>{{ $item->ketua }}</b></p>
                        @endif
                    </div>
                @empty
                    <p class="note">Belum ada data lembaga.</p>
                @endforelse
            </div>
        </div>

        <div data-tab-panel="majelis-tabs" data-value="ortom" hidden>
            <div class="grid">
                @forelse($ortom as $item)
                    <div class="card">
                        <h3>{{ $item->nama }}</h3>
                        <p>{{ $item->deskripsi }}</p>
                        @if($item->ketua)
                            <p style="margin-top:8px;font-size:12px">Ketua: <b>{{ $item->ketua }}</b></p>
                        @endif
                    </div>
                @empty
                    <p class="note">Belum ada data organisasi otonom.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
