<?php

namespace App\Http\Controllers;

use App\Models\Pimpinan;

class PimpinanPublikController extends Controller
{
    public function index()
    {
        $pimpinan = Pimpinan::aktif()->urut()->get();

        return view('publik.pimpinan', compact('pimpinan'));
    }
}
