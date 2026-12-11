<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;

class AgendaPublikController extends Controller
{
    public function index()
    {
        $kegiatan = Kegiatan::with('majelis')
            ->orderBy('tanggal_mulai')
            ->get();

        return view('publik.agenda', compact('kegiatan'));
    }
}
