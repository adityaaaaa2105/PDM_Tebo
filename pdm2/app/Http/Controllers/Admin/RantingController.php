<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ranting;
use App\Models\Cabang;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class RantingController extends Controller
{
    public function index()
    {
        $query = Ranting::with('cabang')->withCount('anggota');

        if ($search = request('q')) {
            $query->where('nama', 'like', "%{$search}%");
        }

        if ($cabangId = request('cabang_id')) {
            $query->where('cabang_id', $cabangId);
        }

        $ranting = $query->paginate(15)->appends(request()->query());
        $semuaCabang = Cabang::orderBy('nama')->get();

        return view('admin.ranting.index', compact('ranting', 'semuaCabang'));
    }

    public function create()
    {
        $semuaCabang = Cabang::orderBy('nama')->get();
        return view('admin.ranting.form', ['ranting' => new Ranting(), 'semuaCabang' => $semuaCabang]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cabang_id' => 'required|exists:cabang,id',
            'nama' => 'required|string|max:255',
            'ketua' => 'required|string|max:255',
        ]);

        $r = Ranting::create($validated);
        ActivityLog::log('Tambah', 'ranting', $r->id, "Menambah ranting: {$r->nama}");

        return redirect()->route('admin.ranting.index')->with('success', 'Ranting berhasil ditambahkan.');
    }

    public function edit(Ranting $ranting)
    {
        $semuaCabang = Cabang::orderBy('nama')->get();
        return view('admin.ranting.form', compact('ranting', 'semuaCabang'));
    }

    public function update(Request $request, Ranting $ranting)
    {
        $validated = $request->validate([
            'cabang_id' => 'required|exists:cabang,id',
            'nama' => 'required|string|max:255',
            'ketua' => 'required|string|max:255',
        ]);

        $ranting->update($validated);
        ActivityLog::log('Ubah', 'ranting', $ranting->id, "Mengubah ranting: {$ranting->nama}");

        return redirect()->route('admin.ranting.index')->with('success', 'Ranting berhasil diperbarui.');
    }

    public function destroy(Ranting $ranting)
    {
        ActivityLog::log('Hapus', 'ranting', $ranting->id, "Menghapus ranting: {$ranting->nama}");
        $ranting->delete();

        return redirect()->route('admin.ranting.index')->with('success', 'Ranting berhasil dihapus.');
    }
}
