<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratController extends Controller
{
    public function index()
    {
        $query = Surat::orderByDesc('tanggal')->orderByDesc('id');

        if ($search = request('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_surat', 'like', "%{$search}%")
                  ->orWhere('perihal', 'like', "%{$search}%")
                  ->orWhere('asal_tujuan', 'like', "%{$search}%");
            });
        }

        if ($jenis = request('jenis')) {
            $query->where('jenis', $jenis);
        }

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        $surat = $query->paginate(15)->appends(request()->query());

        return view('admin.surat.index', compact('surat'));
    }

    public function create()
    {
        $jenis = request('jenis', 'keluar');
        $nomorOtomatis = Surat::generateNomor($jenis);

        return view('admin.surat.form', [
            'surat' => new Surat(['jenis' => $jenis, 'nomor_surat' => $nomorOtomatis, 'tanggal' => now()->toDateString()]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:masuk,keluar',
            'nomor_surat' => 'required|string|max:100|unique:surat,nomor_surat',
            'tanggal' => 'required|date',
            'perihal' => 'required|string|max:255',
            'asal_tujuan' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:5120',
            'status' => 'required|in:Diproses,Selesai',
            'disposisi' => 'nullable|string',
        ], [
            'nomor_surat.unique' => 'Nomor surat sudah digunakan.',
            'file.mimes' => 'Lampiran surat harus berupa file PDF.',
        ]);

        if ($request->hasFile('file')) {
            $validated['file_path'] = $request->file('file')->store('surat', 'public');
        }

        $validated['user_id'] = auth()->id();
        $surat = Surat::create($validated);

        ActivityLog::log('Tambah', 'surat', $surat->id, "Menambah surat {$surat->jenis}: {$surat->nomor_surat}");

        return redirect()->route('admin.surat.index')->with('success', 'Surat berhasil ditambahkan.');
    }

    public function edit(Surat $surat)
    {
        return view('admin.surat.form', compact('surat'));
    }

    public function update(Request $request, Surat $surat)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:masuk,keluar',
            'nomor_surat' => 'required|string|max:100|unique:surat,nomor_surat,' . $surat->id,
            'tanggal' => 'required|date',
            'perihal' => 'required|string|max:255',
            'asal_tujuan' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf|max:5120',
            'status' => 'required|in:Diproses,Selesai',
            'disposisi' => 'nullable|string',
        ], [
            'nomor_surat.unique' => 'Nomor surat sudah digunakan.',
            'file.mimes' => 'Lampiran surat harus berupa file PDF.',
        ]);

        if ($request->hasFile('file')) {
            if ($surat->file_path) {
                Storage::disk('public')->delete($surat->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('surat', 'public');
        }

        $surat->update($validated);
        ActivityLog::log('Ubah', 'surat', $surat->id, "Mengubah surat: {$surat->nomor_surat}");

        return redirect()->route('admin.surat.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(Surat $surat)
    {
        ActivityLog::log('Hapus', 'surat', $surat->id, "Menghapus surat: {$surat->nomor_surat}");
        $surat->delete();

        return redirect()->route('admin.surat.index')->with('success', 'Surat berhasil dihapus.');
    }

    public function cetak(Surat $surat)
    {
        return view('admin.surat.cetak', compact('surat'));
    }
}
