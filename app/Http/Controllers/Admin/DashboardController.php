<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\Ranting;
use App\Models\Anggota;
use App\Models\Kegiatan;
use App\Models\Surat;
use App\Models\Berita;
use App\Models\PesanKontak;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'cabang' => Cabang::count(),
            'ranting' => Ranting::count(),
            'anggota' => Anggota::count(),
            'kegiatan' => Kegiatan::count(),
            'surat_diproses' => Surat::where('status', 'Diproses')->count(),
            'berita_terbit' => Berita::terbit()->count(),
            'pesan_baru' => PesanKontak::belumDibaca()->count(),
        ];

        $kegiatanMendatang = Kegiatan::mendatang()->with('majelis')->limit(5)->get();
        $suratTerbaru = Surat::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'kegiatanMendatang', 'suratTerbaru'));
    }
}
