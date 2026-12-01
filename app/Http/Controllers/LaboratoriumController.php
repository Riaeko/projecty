<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // 1. Menampilkan seluruh data lab dan total PC
    public function index()
    {
        $data_lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($data_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'data_lab'      => $data_lab,
            'total_pc'      => $total_pc,
            'status_aktif'  => 'Semua'
        ]);
    }

    // 2. Menampilkan detail spesifik satu lab berdasarkan kode
    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode ' . $kode . ' tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab
        ]);
    }

    // 3. Memfilter data lab berdasarkan status dari URL
    public function statusLab($status = 'Tersedia')
    {
        $data_lab = Laboratorium::filterBerdasarkanStatus($status);

        // Menghitung total PC dari hasil filter
        $total_pc = 0;
        foreach ($data_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori Laboratorium - Status: ' . ucfirst($status),
            'data_lab'      => $data_lab,
            'total_pc'      => $total_pc,
            'status_aktif'  => ucfirst($status)
        ]);
    }
}