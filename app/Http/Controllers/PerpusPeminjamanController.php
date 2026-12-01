<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PerpusPeminjamanController extends Controller
{
    // Halaman daftar buku & form simulasi uji peminjaman
    public function index()
    {
        $bukus = Buku::orderBy('id', 'asc')->get();

        return view('perpus_uji_index', [
            'bukus' => $bukus
        ]);
    }

    // Proses peminjaman & hitung sisa stok dengan Error Handling (try-catch + abort 404)
    public function prosesPinjam(Request $request, $kode_buku)
    {
        $buku = Buku::where('kode_buku', $kode_buku)->first();

        // 1. Jika kode_buku tidak terdaftar -> abort(404)
        if (!$buku) {
            Log::warning("Percobaan akses kode buku tidak terdaftar: " . $kode_buku);
            abort(404, "Buku dengan kode {$kode_buku} tidak ditemukan di katalog E-Perpustakaan.");
        }

        $jumlah_pinjam = (int) $request->query('jumlah', 1);

        // 2. Praktik Debugging dengan dd() jika URL diberi parameter ?debug=1
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Memeriksa data buku & jumlah pinjam sebelum diproses',
                'kode_buku' => $kode_buku,
                'stok_tersedia' => $buku->stok,
                'jumlah_diminta' => $jumlah_pinjam,
                'data_buku' => $buku->toArray()
            ]);
        }

        // 3. Blok Try-Catch untuk validasi stok habis / input ekstrem
        try {
            if ($jumlah_pinjam <= 0) {
                throw new \Exception("Jumlah buku yang dipinjam tidak valid ({$jumlah_pinjam}). Minimal peminjaman adalah 1 eksemplar.");
            }

            if ($buku->stok <= 0) {
                throw new \Exception("Stok buku '{$buku->judul_buku}' saat ini habis (0 eksemplar). Tidak dapat dipinjam.");
            }

            if ($jumlah_pinjam > $buku->stok) {
                throw new \Exception("Stok tidak mencukupi! Anda meminta {$jumlah_pinjam} buku, tetapi stok '{$buku->judul_buku}' hanya tersisa {$buku->stok}.");
            }

            $sisa_stok = $buku->stok - $jumlah_pinjam;
            $estimasi_denda_per_hari = $jumlah_pinjam * 2000;

            Log::info("Simulasi peminjaman berhasil untuk buku {$kode_buku}", [
                'jumlah_pinjam' => $jumlah_pinjam,
                'sisa_stok' => $sisa_stok
            ]);

            return view('perpus_uji_hasil', [
                'buku' => $buku,
                'jumlah_pinjam' => $jumlah_pinjam,
                'sisa_stok' => $sisa_stok,
                'denda_harian' => number_format($estimasi_denda_per_hari, 0, ',', '.'),
                'pesan_error' => null
            ]);
        } catch (\Throwable $e) {
            Log::error("Error Peminjaman pada Buku {$kode_buku}: " . $e->getMessage());

            return view('perpus_uji_hasil', [
                'buku' => $buku,
                'jumlah_pinjam' => $jumlah_pinjam,
                'sisa_stok' => $buku->stok,
                'denda_harian' => '0',
                'pesan_error' => $e->getMessage()
            ]);
        }
    }
}