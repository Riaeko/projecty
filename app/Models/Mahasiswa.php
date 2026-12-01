<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'nim',
        'nama',
        'jurusan',
        'ipk',
    ];
}


// class Mahasiswa
// {
//     //
//     private static $data_mahasiswa = [
//         [
//             'nim'   => '231011403373',
//             'nama'  => 'Moch. Ariel Hidayatullah',
//             'prodi' => 'Teknik Informatika',
//             'ipk'   => 3.85
//         ],
//         [
//             'nim'   => '2410114002',
//             'nama'  => 'Siti Nabila',
//             'prodi' => 'Teknik Informatika',
//             'ipk'   => 3.92
//         ],
//     ];

    // Fungsi untuk mengambil seluruh data mahasiswa
//     public static function ambilSemua()
//     {
//         return self::$data_mahasiswa;
//     }

//     // Fungsi untuk mencari 1 mahasiswa berdasarkan NIM
//     public static function cariBerdasarkanNim($nim)
//     {
//         foreach (self::$data_mahasiswa as $mhs) {
//             if ($mhs['nim'] === $nim) {
//                 return $mhs;
//             }
//         }
//         return null; // Jika tidak ditemukan
//     }
// }


//kalo pake database, bisa pake code ini
// <?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Mahasiswa extends Model
// {
//     // Menentukan nama tabel di database
//     protected $table = 'mahasiswa';

//     // Menentukan kolom apa saja yang boleh diisi oleh pengguna
//     protected $fillable = ['nim', 'nama', 'prodi', 'ipk'];
// }