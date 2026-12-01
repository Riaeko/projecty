<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\PerpusPeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PerpusLaporanController;
use App\Http\Controllers\KeamananController;
use App\Http\Controllers\PerpusKeamananController;

Route::get('/', function () {
    return view('welcome');
});

//route pertemuan latihan 19
Route::prefix('lab-keamanan')->group(function () {
Route::get('/', [KeamananController::class, 'index']);
Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});

//route pertemuan latihan 17
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
    
});

// Route untuk pertemuan latihan 16
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});


//ini route pertemuan latihan 15
Route::get('/client-mahasiswa', function () {
 return view('client_mahasiswa');
});


// route tugas pertemuan 14
Route::prefix('perpus')->group(function () {
    // Rute Publik (Registrasi & Login)
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);

    Route::get('/login', [PerpusAuthController::class, 'login'])->name('perpus.login');
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    //ini route pertemuan tugas 16
        // Rute QA, Error Handling & Debugging Peminjaman Buku
        Route::get('/uji-peminjaman', [PerpusPeminjamanController::class, 'index']);
        Route::get('/uji-peminjaman/{kode_buku}', [PerpusPeminjamanController::class, 'prosesPinjam']);

    // Rute Laporan & Export PDF/Excel E-Perpustakaan
    Route::get('/laporan', [PerpusLaporanController::class, 'index']);
    Route::get('/laporan/pdf', [PerpusLaporanController::class, 'exportPdf']);
    Route::get('/laporan/excel', [PerpusLaporanController::class, 'exportExcel']);

    // Rute Audit Keamanan XSS & SQL Injection
    Route::get('/audit-keamanan', [PerpusKeamananController::class, 'index']);
    Route::post('/audit-keamanan/ulasan', [PerpusKeamananController::class, 'simpanUlasan']);

    // Rute Terproteksi (Wajib Login)
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', function () {
            return view('perpus_dashboard');
        });

        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        // Rute Khusus Pustakawan
        Route::get('/kelola-buku', function () {
            return view('perpus_kelola_buku');
            })->middleware('role:pustakawan');

        // Rute Khusus Anggota
        Route::get('/pinjam-buku', function () {
            return view('perpus_pinjam_buku');
        })->middleware('role:anggota');

        // Rute untuk menampilkan katalog buku melalui API (latihan 15)
        Route::get('/katalog-api', function () {
            return view('perpus_katalog_api');
        });

        
    });
});

// ini route pertemuan latihan 14
Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1> Panel Ruang Server Admin</h1><p>Halo admin! Kamu memiliki hak akses sebagai administrator.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1> Halaman Pengisian KRS Mahasiswa</h1><p>Silahkan pilih mata kuliah yang ingin diambil.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});


// ini route pertemuan latihan 13



Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

// ini route tugas pertemuan 13
Route::prefix('laboratorium')->group(function () {
    // GET /laboratorium -> memanggil fungsi index
    Route::get('/', [LaboratoriumController::class, 'index']);

    // GET /laboratorium/detail/{kode} -> memanggil fungsi detail
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);

    // GET /laboratorium/status/{status?} -> memanggil fungsi statusLab (parameter opsional)
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

//inimah latihan anjay
// 2. Arahkan URL ke [NamaController::class, 'namaFungsi']
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'detail']);

Route::get('/salam', function () {
    return "Selamat Pagi! Salam hangat selalu";
});

Route::get('/infokampus', function () {
    return "<h1>Universitas pamulang</h1> ";
});

Route::get('/mahasiswa/{nama}', function ($nama) {
    return "halo, ini adalah halaman profil mahasiswa bernama: <b>" . $nama . "</b>";
});

Route::get('/nilai/{matkul}/{skor}', function ($matkul, $skor) {
    return "mata kuliah: <b>" . $matkul . "</b> <br> Nilai Akhir: <b>" . $skor . "</b>";
});

Route::get('/katalog/{kategori?}', function ($kategori = "Semua Kategori Barang") {
    return "menampilkan daftar produk untuk kategori : <b>" . $kategori . "<b>";
});

Route::get('/cek-nim/{nim}', function ($nim) {
    return "NIM Mahasiswa valid: " . $nim;
})->where('nim', '[0-9]+');

Route::get('/biodata', function () {
    return view('biodata', [
        'nim'      => '231011403373',
        'nama'     => 'Moch. Ariel Hidayatullah',
        'prodi'    => 'Teknik Informatika',
        'semester' => 7
    ]);
});

Route::prefix('perpustakaan')->group(function () {

    Route::get('/', function () {
        return view('perpus_beranda', [
            'nama_perpus' => 'Perpustakaan Digital Universitas',
            'alamat'      => 'Gedung Rektorat Lantai 2'
        ]);
    });

    Route::get('/koleksi', function () {
        return view('perpus_koleksi');
    });

    Route::get('/buku/{judul}', function ($judul) {

        $judul_rapi = str_replace('-', ' ', $judul);

        return "<h2>Detail Informasi Buku</h2>
                <p>Judul Buku yang Anda pilih: <b>" . $judul_rapi . "</b></p>
                <p>Status Ketersediaan: <span style='color:green;'>Tersedia di Rak A2</span></p>
                <a href='" . url('/perpustakaan/koleksi') . "'>&laquo; Kembali ke Koleksi Buku</a>";
    });
});

Route::prefix('admin')->group(function () {
    Route::get('/dosen', function () {
        return "Halaman Manajemen Data Dosen (Panel Admin)";
    });

    Route::get('/jadwal', function () {
        return "Halaman Pengaturan Jadwal Kuliah (Panel Admin)";
    });
});

Route::fallback(function () {
    return "<h2 style='color:red; text-align:center; margin-top:50px;'>
        Maaf, halaman yang Anda cari tidak ditemukan (404). <br>
        <a href='/'>Kembali ke Halaman Utama</a>
    </h2>";
});
