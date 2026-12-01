<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    //
    public function index()
    {
        // Example: Returning a view or passing data
        return view('mahasiswa.index');
    }

    public function detail($nim)
    {
        // Example: Returning a view or passing data
        return view('mahasiswa.detail', compact('nim'));
    }
}
