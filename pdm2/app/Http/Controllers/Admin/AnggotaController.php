<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Ranting;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AnggotaController extends Controller
{
    public function index()
    {
        $query = Anggota::with('ranting.cabang');

        if ($search = request('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nbm', 'like', "%{$search}%");
            });
        }

        if ($rantingId = request('ranting_id')) {
            $query->where('ranting_id', $rantingId);
        }

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        $anggota = $query->paginate(20)->appends(request()->query());
        $semuaRanting = Ranting::with('cabang')->orderBy('nama')->get();

        return view('admin.anggota.index', compact('anggota', 'semuaRanting'));
    }

    public function create()
    {
        $semuaRanting = Ranting::with('cabang')->orderBy('nama')->get();
        return view('admin.anggota.form', ['anggota' => new Anggota(), 'semuaRanting' => $semuaRanting]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ranting_id' => 'required|exists:ranting,id',
            'nbm' => 'nullable|string|max:50|unique:anggota,nbm',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,non-aktif',
        ], [
            'nbm.unique' => 'NBM sudah terdaftar.',
            'nama.required' => 'Nama wajib diisi.',
        ]);

        $a = Anggota::create($validated);
        ActivityLog::log('Tambah', 'anggota', $a->id, "Menambah anggota: {$a->nama}");

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggotum)
    {
        $semuaRanting = Ranting::with('cabang')->orderBy('nama')->get();
        return view('admin.anggota.form', ['anggota' => $anggotum, 'semuaRanting' => $semuaRanting]);
    }

    public function update(Request $request, Anggota $anggotum)
    {
        $validated = $request->validate([
            'ranting_id' => 'required|exists:ranting,id',
            'nbm' => 'nullable|string|max:50|unique:anggota,nbm,' . $anggotum->id,
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:aktif,non-aktif',
        ]);

        $anggotum->update($validated);
        ActivityLog::log('Ubah', 'anggota', $anggotum->id, "Mengubah anggota: {$anggotum->nama}");

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggotum)
    {
        ActivityLog::log('Hapus', 'anggota', $anggotum->id, "Menghapus anggota: {$anggotum->nama}");
        $anggotum->delete();

        return redirect()->route('admin.anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('file');
        $rows = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_shift($rows);
        $imported = 0;

        foreach ($rows as $row) {
            if (count($row) < 3) continue;
            $data = array_combine(array_slice($header, 0, count($row)), $row);

            $validator = Validator::make($data, [
                'ranting_id' => 'required|exists:ranting,id',
                'nama' => 'required|string|max:255',
                'jenis_kelamin' => 'required|in:L,P',
            ]);

            if ($validator->passes()) {
                Anggota::create($validator->validated() + ['status' => $data['status'] ?? 'aktif']);
                $imported++;
            }
        }

        ActivityLog::log('Impor', 'anggota', null, "Mengimpor {$imported} anggota dari CSV");

        return redirect()->route('admin.anggota.index')
            ->with('success', "{$imported} anggota berhasil diimpor.");
    }
}
