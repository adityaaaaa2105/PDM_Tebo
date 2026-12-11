<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;

class ProfilController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::getAll();

        return view('publik.profil', compact('pengaturan'));
    }
}
