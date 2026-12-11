<?php

namespace App\Http\Controllers;

use App\Models\AmalUsaha;

class AmalUsahaPublikController extends Controller
{
    public function index()
    {
        $kategori = request('kategori', 'pendidikan');
        $kategoris = ['pendidikan', 'kesehatan', 'sosial', 'ekonomi'];
        $amalUsaha = AmalUsaha::when($kategori !== 'semua', fn($q) => $q->byKategori($kategori))->get();

        return view('publik.amal-usaha', compact('amalUsaha', 'kategori', 'kategoris'));
    }
}
