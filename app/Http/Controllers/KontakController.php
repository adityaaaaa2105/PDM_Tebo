<?php

namespace App\Http\Controllers;

use App\Models\PesanKontak;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::getAll();

        return view('publik.kontak', compact('pengaturan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'keperluan' => 'required|string|max:255',
            'pesan' => 'required|string|max:2000',
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'keperluan.required' => 'Keperluan wajib diisi.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.max' => 'Pesan maksimal 2000 karakter.',
        ]);

        PesanKontak::create($validated);

        $wa = Pengaturan::getValue('whatsapp', '6280000000000');
        $text = "Assalamu'alaikum. Saya {$validated['nama']}. Keperluan: {$validated['keperluan']}. {$validated['pesan']}";
        $waUrl = "https://wa.me/{$wa}?text=" . urlencode($text);

        return redirect()->back()
            ->with('success', 'Pesan berhasil dikirim!')
            ->with('wa_url', $waUrl);
    }
}
