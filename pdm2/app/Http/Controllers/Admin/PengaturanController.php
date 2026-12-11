<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::getAll();
        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $keys = ['profil', 'visi', 'misi', 'alamat', 'telepon', 'email', 'whatsapp', 'periode'];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                Pengaturan::setValue($key, $request->input($key));
            }
        }

        Pengaturan::clearCache();
        ActivityLog::log('Ubah', 'pengaturan', null, 'Memperbarui pengaturan situs');

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
