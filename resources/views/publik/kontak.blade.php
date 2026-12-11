@extends('layouts.app')

@section('title', 'Kontak | PDM Tebo')

@section('content')
<section class="alt" style="min-height:72vh;padding-top:56px">
    <div class="w g2">
        <div>
            <h2>Hubungi kami</h2>
            <p class="lead">Sampaikan pertanyaan, undangan, atau permohonan layanan. Pesan disimpan ke sistem dan dapat dilanjutkan lewat WhatsApp sekretariat.</p>
            <p>
                <b>Sekretariat PDM Tebo</b><br>
                {{ $pengaturan['alamat'] ?? 'Kabupaten Tebo, Jambi' }}<br>
                Telepon/WA: {{ $pengaturan['telepon'] ?? '085143454731' }}<br>
                Surel: {{ $pengaturan['email'] ?? '-' }}
            </p>
        </div>

        <div>
            @include('partials.alerts')

            @if(session('wa_url'))
                <div class="card" style="margin-bottom:16px;border-color:var(--g)">
                    <h3>Lanjutkan ke WhatsApp</h3>
                    <p style="margin-bottom:12px">Pesan Anda telah tercatat di sekretariat. Klik tombol di bawah jika ingin langsung menghubungi via WhatsApp.</p>
                    <a href="{{ session('wa_url') }}" target="_blank" rel="noopener" class="btn"><i class="fa-brands fa-whatsapp"></i> Lanjut ke WhatsApp <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            @endif

            <form method="POST" action="{{ route('kontak.store') }}">
                @csrf
                <label>
                    Nama
                    <input name="nama" value="{{ old('nama') }}" required>
                </label>
                <label>
                    Keperluan
                    <select name="keperluan" required>
                        <option value="Surat dan undangan" @selected(old('keperluan') === 'Surat dan undangan')>Surat dan undangan</option>
                        <option value="Konsultasi program" @selected(old('keperluan') === 'Konsultasi program')>Konsultasi program</option>
                        <option value="Permohonan layanan AUM" @selected(old('keperluan') === 'Permohonan layanan AUM')>Permohonan layanan AUM</option>
                        <option value="Lainnya" @selected(old('keperluan') === 'Lainnya')>Lainnya</option>
                    </select>
                </label>
                <label>
                    Pesan
                    <textarea name="pesan" rows="4" required>{{ old('pesan') }}</textarea>
                </label>
                <button type="submit" class="btn">Kirim Pesan</button>
            </form>
        </div>
    </div>
</section>
@endsection
