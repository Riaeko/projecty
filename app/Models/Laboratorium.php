<?php

namespace App\Models;

class Laboratorium
{
    // Data sumber laboratorium disimpan di dalam Model
    private static $daftar_lab = [
        [
            'kode_lab'         => 'LAB-01',
            'nama_lab'         => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Ahmad Fauzi, M.T.',
            'kapasitas_pc'     => 40,
            'status'           => 'Tersedia',
            'fasilitas'        => 'PC Intel i5, RAM 16GB, Projector, Full AC'
        ],
        [
            'kode_lab'         => 'LAB-02',
            'nama_lab'         => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc'     => 30,
            'status'           => 'Tersedia',
            'fasilitas'        => 'Router Mikrotik, Cisco Switch, PC Core i7'
        ],
        [
            'kode_lab'         => 'LAB-03',
            'nama_lab'         => 'Lab Kecerdasan Buatan & Data',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc'     => 25,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => 'Workstation Workstation GPU RTX 3080, Smart Board'
        ],
        [
            'kode_lab'         => 'LAB-04',
            'nama_lab'         => 'Lab Sistem Informasi & Database',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc'     => 35,
            'status'           => 'Tersedia',
            'fasilitas'        => 'PC Core i5, Dual Monitor Setup, Server Local'
        ],
        [
            'kode_lab'         => 'LAB-05',
            'nama_lab'         => 'Lab Multimedia & Game Dev',
            'penanggung_jawab' => 'Dimas Anggara, M.T.',
            'kapasitas_pc'     => 20,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => 'Drawing Tablet Wacom, PC High-End, VR Headset'
        ],
    ];

    // Method 1: Mengambil seluruh data lab
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mengembalikan satu data lab spesifik berdasarkan kode
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Mengembalikan daftar lab berdasarkan statusnya
    public static function filterBerdasarkanStatus($status)
    {
        $hasil_filter = [];
        foreach (self::$daftar_lab as $lab) {
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil_filter[] = $lab;
            }
        }
        return $hasil_filter;
    }
}