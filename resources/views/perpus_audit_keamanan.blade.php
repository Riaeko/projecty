<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Keamanan E-Perpustakaan - Anti-XSS &amp; Anti-SQLi</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 24px; color: #1e293b; }
        .banner { max-width: 1100px; margin: 0 auto 20px; background: #1b365d; color: #fff; padding: 16px 22px; border-radius: 8px; }
        .grid { display: flex; gap: 20px; max-width: 1100px; margin: auto; align-items: flex-start; flex-wrap: wrap; }
        .card { flex: 1; min-width: 340px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h3 { margin-top: 0; color: #1b365d; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; }
        input, select, textarea { width: 100%; padding: 8px; margin: 6px 0 12px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; }
        button { background: #1b365d; color: #fff; border: none; padding: 9px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; font-size: 13px; }
        th { background: #1b365d; color: #fff; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 5px; margin-bottom: 12px; font-size: 13px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 5px; margin-bottom: 12px; font-size: 13px; }
        .komen { background: #f8fafc; border: 1px solid #cbd5e1; padding: 10px; border-radius: 6px; margin-top: 10px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="banner">
        <h2 style="margin:0;">Audit Keamanan E-Perpustakaan Kampus (Mitigasi XSS &amp; SQL Injection)</h2>
    </div>

    <div class="grid">
        <!-- PANEL 1: PENCARIAN & SORTING BUKU ANTI-SQL INJECTION -->
        <div class="card">
            <h3>1. Pencarian Katalog Buku (Anti-SQLi)</h3>
            <form method="GET" action="{{ url('/perpus/audit-keamanan') }}">
                <input type="text" name="q" value="{{ $keyword }}" placeholder="Uji SQLi: ' OR '1'='1  atau  ' UNION SELECT 1,2,3 --">
                <select name="sort">
                    <option value="kode_buku" {{ $sort === 'kode_buku' ? 'selected' : '' }}>Urutkan: Kode Buku</option>
                    <option value="judul_buku" {{ $sort === 'judul_buku' ? 'selected' : '' }}>Urutkan: Judul Buku</option>
                    <option value="penulis" {{ $sort === 'penulis' ? 'selected' : '' }}>Urutkan: Penulis</option>
                    <option value="stok" {{ $sort === 'stok' ? 'selected' : '' }}>Urutkan: Stok</option>
                </select>
                <button type="submit">Cari Koleksi</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bukus as $b)
                    <tr>
                        <td><b>{{ $b->kode_buku }}</b></td>
                        <td>{{ $b->judul_buku }}</td>
                        <td>{{ $b->penulis }}</td>
                        <td>{{ $b->stok }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">Data tidak ditemukan (Payload SQL Injection berhasil ditangkal).</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PANEL 2: FORM ULASAN BUKU ANTI-XSS & CSRF -->
        <div class="card">
            <h3>2. Ulasan &amp; Referensi Buku (Anti-XSS &amp; CSRF)</h3>

            @if (session('sukses'))
                <div class="alert-ok">{{ session('sukses') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-err">
                    @foreach ($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ url('/perpus/audit-keamanan/ulasan') }}">
                @csrf
                <input type="text" name="nama_peminjam" value="{{ old('nama_peminjam') }}" placeholder="Nama Peminjam" required>
                <input type="text" name="kode_buku" value="{{ old('kode_buku') }}" placeholder="Kode Buku (Contoh: BK-001)" required>
                <input type="text" name="link_referensi" value="{{ old('link_referensi') }}" placeholder="Link Referensi Opsional (Uji: javascript:alert(1))">
                <textarea name="catatan_ulasan" rows="3" placeholder="Uji XSS: <script>alert('XSS')</script> atau <img src=x onerror=alert(1)>" required>{{ old('catatan_ulasan') }}</textarea>
                <button type="submit">Kirim Ulasan Aman</button>
            </form>

            @foreach ($ulasan as $u)
            <div class="komen">
                <b>{{ $u['nama_peminjam'] }}</b> — Kode: <code>{{ $u['kode_buku'] }}</code><br>
                {{-- AMAN: Blade {{ }} melakukan HTML Entity Escaping otomatis --}}
                <p style="margin:6px 0;">{{ $u['catatan_ulasan'] }}</p>
                @if (!empty($u['link_referensi']))
                    <a href="{{ $u['link_referensi'] }}" target="_blank" rel="noopener noreferrer">Tautan Referensi</a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>