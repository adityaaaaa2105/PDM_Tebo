<?php

namespace App\Http\Controllers;

use App\Models\Berita;

class BeritaPublikController extends Controller
{
    public function index()
    {
        $query = Berita::terbit()->latest('published_at');

        if ($search = request('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        if ($kategori = request('kategori')) {
            $query->where('kategori', $kategori);
        }

        $berita = $query->paginate(9)->appends(request()->query());
        $kategoris = Berita::terbit()->distinct()->pluck('kategori');

        return view('publik.berita.index', compact('berita', 'kategoris'));
    }

    public function show(Berita $berita)
    {
        abort_unless($berita->status === 'terbit', 404);

        $terkait = Berita::terbit()
            ->where('id', '!=', $berita->id)
            ->where('kategori', $berita->kategori)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('publik.berita.show', compact('berita', 'terkait'));
    }
}
