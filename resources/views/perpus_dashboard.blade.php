<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Portal E-Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/perpus/dashboard') }}">E-Perpustakaan Kampus</a>
        <div class="d-flex align-items-center">
            <form action="{{ url('/perpus/logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-1">Selamat Datang, {{ Auth::user()->name }}!</h4>
                    <p class="text-muted mb-0">Email: {{ Auth::user()->email }}</p>
                </div>
                <div>
                    @if (Auth::user()->role === 'pustakawan')
                        <span class="badge bg-primary fs-6 px-3 py-2">Role: Pustakawan</span>
                    @else
                        <span class="badge bg-success fs-6 px-3 py-2">Role: Anggota</span>
                    @endif
                </div>
            </div>

            <hr>

            <h6 class="fw-bold mb-3">Menu Navigasi Portal:</h6>
            <div class="d-flex gap-2">
                <a href="{{ url('/perpus/kelola-buku') }}" class="btn btn-outline-primary">
                    Kelola Buku (Khusus Pustakawan)
                </a>
                <a href="{{ url('/perpus/pinjam-buku') }}" class="btn btn-outline-success">
                    Pinjam Buku (Khusus Anggota)
                </a>
            </div>
            <small class="text-muted d-block mt-2">
                *Mencoba mengakses menu yang tidak sesuai dengan role Anda akan menghasilkan error 403 Forbidden.
            </small>
        </div>
    </div>
</div>
</body>
</html>