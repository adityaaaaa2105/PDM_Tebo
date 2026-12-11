<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pimpinan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PimpinanController extends Controller
{
    public function index()
    {
        $query = Pimpinan::urut();

        if ($search = request('q')) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('jabatan', 'like', "%{$search}%");
        }

        $pimpinan = $query->paginate(15)->appends(request()->query());

        return view('admin.pimpinan.index', compact('pimpinan'));
    }

    public function create()
    {
        return view('admin.pimpinan.form', ['pimpinan' => new Pimpinan()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'periode' => 'nullable|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'urutan' => 'integer|min:0',
            'aktif' => 'boolean',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('pimpinan', 'public');
        }

        $validated['aktif'] = $request->boolean('aktif');
        $p = Pimpinan::create($validated);

        ActivityLog::log('Tambah', 'pimpinan', $p->id, "Menambah pimpinan: {$p->nama}");

        return redirect()->route('admin.pimpinan.index')->with('success', 'Pimpinan berhasil ditambahkan.');
    }

    public function edit(Pimpinan $pimpinan)
    {
        return view('admin.pimpinan.form', compact('pimpinan'));
    }

    public function update(Request $request, Pimpinan $pimpinan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'periode' => 'nullable|string|max:100',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'urutan' => 'integer|min:0',
            'aktif' => 'boolean',
        ]);

        if ($request->hasFile('foto')) {
            if ($pimpinan->foto) {
                Storage::disk('public')->delete($pimpinan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('pimpinan', 'public');
        }

        $validated['aktif'] = $request->boolean('aktif');
        $pimpinan->update($validated);

        ActivityLog::log('Ubah', 'pimpinan', $pimpinan->id, "Mengubah pimpinan: {$pimpinan->nama}");

        return redirect()->route('admin.pimpinan.index')->with('success', 'Pimpinan berhasil diperbarui.');
    }

    public function destroy(Pimpinan $pimpinan)
    {
        if ($pimpinan->foto) {
            Storage::disk('public')->delete($pimpinan->foto);
        }

        ActivityLog::log('Hapus', 'pimpinan', $pimpinan->id, "Menghapus pimpinan: {$pimpinan->nama}");
        $pimpinan->delete();

        return redirect()->route('admin.pimpinan.index')->with('success', 'Pimpinan berhasil dihapus.');
    }
}
