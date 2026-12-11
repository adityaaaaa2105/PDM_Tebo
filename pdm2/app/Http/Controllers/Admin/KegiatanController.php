<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\KegiatanLampiran;
use App\Models\Majelis;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    public function index()
    {
        $query = Kegiatan::with('majelis')->orderByDesc('tanggal_mulai');

        if ($search = request('q')) {
            $query->where('judul', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
        }

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        $kegiatan = $query->paginate(15)->appends(request()->query());

        return view('admin.kegiatan.index', compact('kegiatan'));
    }

    public function create()
    {
        $majelis = Majelis::urut()->get();
        return view('admin.kegiatan.form', ['kegiatan' => new Kegiatan(), 'majelis' => $majelis]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'required|string|max:255',
            'majelis_id' => 'nullable|exists:majelis,id',
            'status' => 'required|in:Rencana,Berlangsung,Selesai',
            'lampiran.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        $validated['user_id'] = auth()->id();
        $kegiatan = Kegiatan::create($validated);

        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $path = $file->store('kegiatan', 'public');
                KegiatanLampiran::create([
                    'kegiatan_id' => $kegiatan->id,
                    'nama_file' => $file->getClientOriginalName(),
                    'path' => $path,
                ]);
            }
        }

        ActivityLog::log('Tambah', 'kegiatan', $kegiatan->id, "Menambah kegiatan: {$kegiatan->judul}");

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Kegiatan $kegiatan)
    {
        $majelis = Majelis::urut()->get();
        $kegiatan->load('lampiran');
        return view('admin.kegiatan.form', compact('kegiatan', 'majelis'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'required|string|max:255',
            'majelis_id' => 'nullable|exists:majelis,id',
            'status' => 'required|in:Rencana,Berlangsung,Selesai',
            'lampiran.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:5120',
        ]);

        $kegiatan->update($validated);

        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $file) {
                $path = $file->store('kegiatan', 'public');
                KegiatanLampiran::create([
                    'kegiatan_id' => $kegiatan->id,
                    'nama_file' => $file->getClientOriginalName(),
                    'path' => $path,
                ]);
            }
        }

        ActivityLog::log('Ubah', 'kegiatan', $kegiatan->id, "Mengubah kegiatan: {$kegiatan->judul}");

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        ActivityLog::log('Hapus', 'kegiatan', $kegiatan->id, "Menghapus kegiatan: {$kegiatan->judul}");
        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }

    public function hapusLampiran(KegiatanLampiran $lampiran)
    {
        Storage::disk('public')->delete($lampiran->path);
        $lampiran->delete();

        return back()->with('success', 'Lampiran berhasil dihapus.');
    }
}
