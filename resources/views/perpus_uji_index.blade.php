<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QA & Error Handling - E-Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .btn { display: inline-block; padding: 6px 10px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; margin-right: 4px; }
        .btn-warn { background: #e67e22; }
        .btn-debug { background: #8e44ad; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Panel Simulasi Error Handling & Debugging E-Perpustakaan</h2>
        <p>Pilih buku dari database <code>bukus</code> untuk menguji skenario normal, stok ekstrem (try-catch), debugging <code>dd()</code>, dan error 404:</p>

        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Stok</th>
                    <th>Aksi Uji Coba</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $buku)
                <tr>
                    <td><b>{{ $buku->kode_buku }}</b></td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->stok }} eks</td>
                    <td>
                        <a href="{{ url('/perpus/uji-peminjaman/' . $buku->kode_buku . '?jumlah=1') }}" class="btn">Pinjam 1 (Normal)</a>
                        <a href="{{ url('/perpus/uji-peminjaman/' . $buku->kode_buku . '?jumlah=999') }}" class="btn btn-warn">Pinjam 999 (Ekstrem)</a>
                        <a href="{{ url('/perpus/uji-peminjaman/' . $buku->kode_buku . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">Belum ada data buku. Silakan tambahkan buku terlebih dahulu di <code>/perpus/katalog-api</code>.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <p style="margin-top: 20px; font-size: 14px;">
            <b>Uji Error 404:</b>
            <a href="{{ url('/perpus/uji-peminjaman/BK-TIDAK-ADA') }}">Klik di sini untuk menguji Kode Buku yang tidak terdaftar (BK-TIDAK-ADA)</a>
        </p>
    </div>
</body>
</html>