<?php

namespace App\Http\Controllers;

use App\Models\Alat;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::latest()->get();

        return view('alat.index', compact('alats'));
    }
}