<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Majelis;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class MajelisController extends Controller
{
    public function index()
    {
        $query = Majelis::urut();

        if ($search = request('q')) {
            $query->where('nama', 'like', "%{$search}%");
        }

        if ($jenis = request('jenis')) {
            $query->byJenis($jenis);
        }

        $majelis = $query->paginate(15)->appends(request()->query());

        return view('admin.majelis.index', compact('majelis'));
    }

    public function create()
    {
        return view('admin.majelis.form', ['majelis' => new Majelis()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:majelis,lembaga,ortom',
            'deskripsi' => 'nullable|string|max:2000',
            'ketua' => 'nullable|string|max:255',
            'urutan' => 'integer|min:0',
        ]);

        $m = Majelis::create($validated);
        ActivityLog::log('Tambah', 'majelis', $m->id, "Menambah {$m->jenis}: {$m->nama}");

        return redirect()->route('admin.majelis.index')->with('success', ucfirst($m->jenis) . ' berhasil ditambahkan.');
    }

    public function edit(Majelis $majeli)
    {
        return view('admin.majelis.form', ['majelis' => $majeli]);
    }

    public function update(Request $request, Majelis $majeli)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|in:majelis,lembaga,ortom',
            'deskripsi' => 'nullable|string|max:2000',
            'ketua' => 'nullable|string|max:255',
            'urutan' => 'integer|min:0',
        ]);

        $majeli->update($validated);
        ActivityLog::log('Ubah', 'majelis', $majeli->id, "Mengubah {$majeli->jenis}: {$majeli->nama}");

        return redirect()->route('admin.majelis.index')->with('success', ucfirst($majeli->jenis) . ' berhasil diperbarui.');
    }

    public function destroy(Majelis $majeli)
    {
        ActivityLog::log('Hapus', 'majelis', $majeli->id, "Menghapus {$majeli->jenis}: {$majeli->nama}");
        $majeli->delete();

        return redirect()->route('admin.majelis.index')->with('success', 'Data berhasil dihapus.');
    }
}
