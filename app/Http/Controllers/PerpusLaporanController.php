<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PerpusLaporanController extends Controller
{
    // Ambil data buku dari database dengan filter status stok
    private function ambilDataBuku($status = 'Semua')
    {
        $query = Buku::orderBy('kode_buku', 'asc');

        if ($status === 'Tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($status === 'Habis') {
            $query->where('stok', '<=', 0);
        }

        return $query->get();
    }

    // Hitung rekapitulasi jumlah judul, total eksemplar, dan buku habis
    private function hitungRekap($bukus)
    {
        $total_judul = $bukus->count();
        $total_eksemplar = $bukus->sum('stok');
        $buku_habis = $bukus->where('stok', '<=', 0)->count();

        return [
            'total_judul' => $total_judul,
            'total_eksemplar' => $total_eksemplar,
            'buku_habis' => $buku_habis,
        ];
    }

    // 1. Halaman Utama Laporan di Web (/perpus/laporan)
    public function index(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $bukus = $this->ambilDataBuku($status);
        $rekap = $this->hitungRekap($bukus);

        return view('perpus_laporan_index', [
            'bukus' => $bukus,
            'status_aktif' => $status,
            'rekap' => $rekap,
        ]);
    }

    // 2. Export ke Format PDF menggunakan DomPDF (/perpus/laporan/pdf)
    public function exportPdf(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $mode = $request->query('mode', 'download');

        $bukus = $this->ambilDataBuku($status);
        $rekap = $this->hitungRekap($bukus);

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'bukus' => $bukus,
            'status_aktif' => $status,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Katalog-Perpus-' . $status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export ke Format Excel / CSV (/perpus/laporan/excel)
    public function exportExcel(Request $request)
    {
        $status = $request->query('status', 'Semua');
        $bukus = $this->ambilDataBuku($status);
        $rekap = $this->hitungRekap($bukus);

        $nama_file = 'Laporan-Katalog-Perpus-' . $status . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($bukus, $rekap) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar terbaca rapi di Microsoft Excel & Google Sheets
            fwrite($handle, "\xEF\xBB\xBF");

            // Header Kolom
            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok (Eks)', 'Status'], ';');

            // Baris Data Buku
            $no = 1;
            foreach ($bukus as $buku) {
                fputcsv($handle, [
                    $no++,
                    $buku->kode_buku,
                    $buku->judul_buku,
                    $buku->penulis,
                    $buku->stok,
                    $buku->stok > 0 ? 'Tersedia' : 'Stok Habis',
                ], ';');
            }

            // Rekapitulasi Total di Bawah Tabel
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', 'TOTAL JUDUL KOLEKSI', '', $rekap['total_judul'], 'Judul'], ';');
            fputcsv($handle, ['', '', 'TOTAL EKSEMPLAR TERSEDIA', '', $rekap['total_eksemplar'], 'Eksemplar'], ';');
            fputcsv($handle, ['', '', 'KOLEKSI STOK HABIS', '', $rekap['buku_habis'], 'Judul'], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}