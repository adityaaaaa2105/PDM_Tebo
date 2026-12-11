<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Surat {{ $surat->nomor_surat }}</title>
    @vite(['resources/css/pdm.css'])
    <style>
        body{background:#fff;font-family:Georgia,serif;color:#111;max-width:760px;margin:32px auto;padding:0 20px;line-height:1.6}
        .kop{display:flex;align-items:center;gap:16px;border-bottom:3px double #0b5a3e;padding-bottom:12px;margin-bottom:24px}
        .kop img{width:64px;height:64px}
        .kop h1{margin:0;font-size:18px;color:#0b5a3e}
        .kop p{margin:2px 0 0;font-size:13px;color:#555}
        table{width:100%;border-collapse:collapse;margin:16px 0}
        td{padding:8px 4px;vertical-align:top}
        td:first-child{width:160px;font-weight:bold}
        .box{border:1px solid #ccc;padding:14px;border-radius:6px;margin-top:16px}
        @media print{.no-print{display:none}}
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom:20px">
        <button class="btn" onclick="window.print()"><i class="fa-solid fa-print"></i> Cetak / Simpan PDF</button>
    </div>

    <div class="kop">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
        <div>
            <h1>PIMPINAN DAERAH MUHAMMADIYAH KABUPATEN TEBO</h1>
            <p>Lembar Administrasi Surat {{ ucfirst($surat->jenis) }}</p>
        </div>
    </div>

    <table>
        <tr><td>Nomor Surat</td><td>: {{ $surat->nomor_surat }}</td></tr>
        <tr><td>Jenis</td><td>: Surat {{ ucfirst($surat->jenis) }}</td></tr>
        <tr><td>Tanggal</td><td>: {{ $surat->tanggal->translatedFormat('d F Y') }}</td></tr>
        <tr><td>Perihal</td><td>: {{ $surat->perihal }}</td></tr>
        <tr><td>Asal / Tujuan</td><td>: {{ $surat->asal_tujuan }}</td></tr>
        <tr><td>Status</td><td>: {{ $surat->status }}</td></tr>
    </table>

    @if($surat->ringkasan)
        <div class="box">
            <strong>Ringkasan:</strong><br>
            {!! nl2br(e($surat->ringkasan)) !!}
        </div>
    @endif

    @if($surat->disposisi)
        <div class="box">
            <strong>Disposisi:</strong><br>
            {!! nl2br(e($surat->disposisi)) !!}
        </div>
    @endif
</body>
</html>
