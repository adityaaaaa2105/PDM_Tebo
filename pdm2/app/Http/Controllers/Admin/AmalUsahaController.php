<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AmalUsaha;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AmalUsahaController extends Controller
{
    public function index()
    {
        $query = AmalUsaha::latest();

        if ($search = request('q')) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('pimpinan', 'like', "%{$search}%");
        }

        if ($kategori = request('kategori')) {
            $query->byKategori($kategori);
        }

        $amalUsaha = $query->paginate(15)->appends(request()->query());

        return view('admin.amal-usaha.index', compact('amalUsaha'));
    }

    public function create()
    {
        return view('admin.amal-usaha.form', ['amalUsaha' => new AmalUsaha()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:pendidikan,kesehatan,sosial,ekonomi',
            'alamat' => 'nullable|string|max:500',
            'pimpinan' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string|max:2000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('amal-usaha', 'public');
        }

        $aum = AmalUsaha::create($validated);
        ActivityLog::log('Tambah', 'amal_usaha', $aum->id, "Menambah AUM: {$aum->nama}");

        return redirect()->route('admin.amal-usaha.index')->with('success', 'Amal Usaha berhasil ditambahkan.');
    }

    public function edit(AmalUsaha $amalUsaha)
    {
        return view('admin.amal-usaha.form', compact('amalUsaha'));
    }

    public function update(Request $request, AmalUsaha $amalUsaha)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:pendidikan,kesehatan,sosial,ekonomi',
            'alamat' => 'nullable|string|max:500',
            'pimpinan' => 'nullable|string|max:255',
            'kontak' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string|max:2000',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($amalUsaha->foto) {
                Storage::disk('public')->delete($amalUsaha->foto);
            }
            $validated['foto'] = $request->file('foto')->store('amal-usaha', 'public');
        }

        $amalUsaha->update($validated);
        ActivityLog::log('Ubah', 'amal_usaha', $amalUsaha->id, "Mengubah AUM: {$amalUsaha->nama}");

        return redirect()->route('admin.amal-usaha.index')->with('success', 'Amal Usaha berhasil diperbarui.');
    }

    public function destroy(AmalUsaha $amalUsaha)
    {
        if ($amalUsaha->foto) {
            Storage::disk('public')->delete($amalUsaha->foto);
        }

        ActivityLog::log('Hapus', 'amal_usaha', $amalUsaha->id, "Menghapus AUM: {$amalUsaha->nama}");
        $amalUsaha->delete();

        return redirect()->route('admin.amal-usaha.index')->with('success', 'Amal Usaha berhasil dihapus.');
    }
}
