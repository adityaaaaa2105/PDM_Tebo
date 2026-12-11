<?php

namespace App\Http\Controllers;

use App\Models\Cabang;
use App\Models\Kegiatan;
use App\Models\Pengaturan;
use App\Models\Ranting;
use App\Models\Anggota;

class BerandaController extends Controller
{
    public function index()
    {
        $stats = [
            'cabang' => Cabang::count(),
            'ranting' => Ranting::count(),
            'anggota' => Anggota::count(),
            'kegiatan' => Kegiatan::count(),
        ];

        return view('publik.beranda', compact('stats'));
    }
}
