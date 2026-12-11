<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PesanKontak;
use App\Models\ActivityLog;

class PesanController extends Controller
{
    public function index()
    {
        $query = PesanKontak::latest();

        if ($search = request('q')) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('pesan', 'like', "%{$search}%");
        }

        $pesan = $query->paginate(20)->appends(request()->query());

        return view('admin.pesan.index', compact('pesan'));
    }

    public function tandaiBaca(PesanKontak $pesan)
    {
        $pesan->update(['dibaca' => true]);
        ActivityLog::log('Baca', 'pesan_kontak', $pesan->id, "Menandai pesan dari {$pesan->nama} sudah dibaca");

        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function destroy(PesanKontak $pesan)
    {
        ActivityLog::log('Hapus', 'pesan_kontak', $pesan->id, "Menghapus pesan dari {$pesan->nama}");
        $pesan->delete();

        return back()->with('success', 'Pesan berhasil dihapus.');
    }
}
