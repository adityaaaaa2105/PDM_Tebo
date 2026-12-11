<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cabang;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class CabangController extends Controller
{
    public function index()
    {
        $query = Cabang::withCount('ranting');

        if ($search = request('q')) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('kecamatan', 'like', "%{$search}%");
        }

        $cabang = $query->paginate(15)->appends(request()->query());

        return view('admin.cabang.index', compact('cabang'));
    }

    public function create()
    {
        return view('admin.cabang.form', ['cabang' => new Cabang()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'ketua' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'telepon' => 'nullable|string|max:20',
        ]);

        $c = Cabang::create($validated);
        ActivityLog::log('Tambah', 'cabang', $c->id, "Menambah cabang: {$c->nama}");

        return redirect()->route('admin.cabang.index')->with('success', 'Cabang berhasil ditambahkan.');
    }

    public function edit(Cabang $cabang)
    {
        return view('admin.cabang.form', compact('cabang'));
    }

    public function update(Request $request, Cabang $cabang)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'ketua' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:500',
            'telepon' => 'nullable|string|max:20',
        ]);

        $cabang->update($validated);
        ActivityLog::log('Ubah', 'cabang', $cabang->id, "Mengubah cabang: {$cabang->nama}");

        return redirect()->route('admin.cabang.index')->with('success', 'Cabang berhasil diperbarui.');
    }

    public function destroy(Cabang $cabang)
    {
        ActivityLog::log('Hapus', 'cabang', $cabang->id, "Menghapus cabang: {$cabang->nama}");
        $cabang->delete();

        return redirect()->route('admin.cabang.index')->with('success', 'Cabang berhasil dihapus.');
    }
}
