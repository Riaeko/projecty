<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku - E-Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/perpus/dashboard') }}">Portal E-Perpustakaan</a>
        <span class="badge bg-success">Role: {{ Auth::user()->role }}</span>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-2">Halaman Pinjam Buku (Khusus Anggota)</h4>
            <p class="text-muted">Halo, <strong>{{ Auth::user()->name }}</strong>. Silakan pilih buku yang ingin Anda pinjam dari katalog kampus.</p>
            <hr>
            <a href="{{ url('/perpus/dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>
    </div>
</div>
</body>
</html>