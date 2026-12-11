<?php

namespace App\Http\Controllers;

use App\Models\Majelis;

class MajelisPublikController extends Controller
{
    public function index()
    {
        $majelis = Majelis::byJenis('majelis')->urut()->get();
        $lembaga = Majelis::byJenis('lembaga')->urut()->get();
        $ortom = Majelis::byJenis('ortom')->urut()->get();

        return view('publik.majelis', compact('majelis', 'lembaga', 'ortom'));
    }
}
