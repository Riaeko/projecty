<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class PerpusKeamananController extends Controller
{
    public function index(Request $request)
    {
        // 1. Validasi input pencarian & pengurutan di sisi server
        $request->validate([
            'q' => 'nullable|string|max:100',
            'sort' => 'nullable|string|max:30',
        ]);

        // 2. WHITELIST KOLOM PENGURUTAN (Mencegah SQL Injection pada ORDER BY dinamis)
        $kolomDiizinkan = ['kode_buku', 'judul_buku', 'penulis', 'stok'];
        $sortInput = $request->query('sort', 'kode_buku');
        $sort = in_array($sortInput, $kolomDiizinkan, true) ? $sortInput : 'kode_buku';

        // 3. PENCARIAN AMAN ANTI-SQL INJECTION (Eloquent ORM Parameter Binding)
        $keyword = $request->query('q');
        $query = Buku::query();

        if (!empty($keyword)) {
            $query->where(function ($subQuery) use ($keyword) {
                $subQuery->where('kode_buku', 'like', '%' . $keyword . '%')
                         ->orWhere('judul_buku', 'like', '%' . $keyword . '%')
                         ->orWhere('penulis', 'like', '%' . $keyword . '%');
            });
        }

        $bukus = $query->orderBy($sort, 'asc')->get();

        // Ambil daftar ulasan buku dari session (aman untuk simulasi tanpa tabel tambahan)
        $ulasan = session('perpus_ulasan', []);

        return view('perpus_audit_keamanan', [
            'bukus' => $bukus,
            'keyword' => $keyword,
            'sort' => $sort,
            'ulasan' => $ulasan,
        ]);
    }

    public function simpanUlasan(Request $request)
    {
        // Validasi input ketat (termasuk validasi URL referensi dengan url:http,https)
        $validated = $request->validate([
            'nama_peminjam' => 'required|string|max:60',
            'kode_buku' => 'required|string|max:30',
            'link_referensi' => 'nullable|url:http,https|max:200',
            'catatan_ulasan' => 'required|string|max:300',
        ]);

        $ulasanLama = session('perpus_ulasan', []);
        array_unshift($ulasanLama, $validated);
        session(['perpus_ulasan' => $ulasanLama]);

        return redirect('/perpus/audit-keamanan')
            ->with('sukses', 'Ulasan buku berhasil disimpan aman dengan Blade Auto-Escaping & CSRF Protection!');
    }
}