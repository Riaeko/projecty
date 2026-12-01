<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PerpusMandiriTest extends TestCase
{
    use DatabaseTransactions;

    public function test_halaman_utama_uji_peminjaman_dapat_diakses(): void
    {
        Buku::create([
            'kode_buku' => 'BK-TEST-01',
            'judul_buku' => 'Algoritma & Struktur Data Modern',
            'penulis' => 'Budi Raharjo',
            'stok' => 10,
        ]);

        $response = $this->get('/perpus/uji-peminjaman');

        $response->assertStatus(200);
        $response->assertSee('Panel Simulasi Error Handling');
        $response->assertSee('Algoritma & Struktur Data Modern');
    }

    public function test_error_handling_saat_jumlah_pinjam_melebihi_stok(): void
    {
        Buku::create([
            'kode_buku' => 'BK-TEST-02',
            'judul_buku' => 'Arsitektur Cloud Computing',
            'penulis' => 'Rina Kartika',
            'stok' => 3,
        ]);

        $response = $this->get('/perpus/uji-peminjaman/BK-TEST-02?jumlah=50');

        $response->assertStatus(200);
        $response->assertSee('Stok tidak mencukupi!');
    }

    public function test_kode_buku_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->get('/perpus/uji-peminjaman/BK-PALSU-999');

        $response->assertStatus(404);
    }
}