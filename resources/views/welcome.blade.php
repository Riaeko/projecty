<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemrograman Web 2 — Kumpulan Latihan &amp; Tugas</title>
    <style>
        :root {
            --bg-page: #fbfbfd;
            --bg-card: #ffffff;
            --bg-pill: #f5f5f7;
            --text-primary: #1d1d1f;
            --text-secondary: #86868b;
            --text-body: #424245;
            --accent-blue: #0071e3;
            --accent-blue-hover: #0077ed;
            --border-subtle: rgba(0, 0, 0, 0.06);
        }

        * {
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Inter", "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-primary);
            margin: 0;
            padding: 0;
            line-height: 1.47;
        }

        /* Top Navigation Bar ala Apple.com */
        .top-nav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(251, 251, 253, 0.8);
            backdrop-filter: saturate(180%) blur(20px);
            -webkit-backdrop-filter: saturate(180%) blur(20px);
            border-bottom: 1px solid var(--border-subtle);
        }

        .nav-inner {
            max-width: 980px;
            margin: 0 auto;
            height: 48px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: var(--text-body);
        }

        .nav-brand {
            font-weight: 600;
            color: var(--text-primary);
            letter-spacing: -0.01em;
        }

        .nav-meta {
            color: var(--text-secondary);
        }

        /* Hero Section */
        .container {
            max-width: 980px;
            margin: 0 auto;
            padding: 64px 24px 80px;
        }

        .hero {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 56px;
        }

        .eyebrow {
            display: inline-block;
            font-size: 13px;
            font-weight: 600;
            color: var(--accent-blue);
            letter-spacing: -0.01em;
            margin-bottom: 10px;
        }

        h1 {
            margin: 0 0 16px 0;
            font-size: 44px;
            font-weight: 700;
            letter-spacing: -0.03em;
            line-height: 1.08;
            color: var(--text-primary);
        }

        .subtitle {
            margin: 0;
            font-size: 19px;
            font-weight: 400;
            letter-spacing: -0.015em;
            color: var(--text-secondary);
            line-height: 1.45;
        }

        /* Bento Grid */
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        @media (max-width: 740px) {
            h1 { font-size: 32px; }
            .subtitle { font-size: 17px; }
            .bento-grid { grid-template-columns: 1fr; }
        }

        .bento-card {
            background: var(--bg-card);
            border-radius: 22px;
            padding: 30px 32px;
            border: 1px solid var(--border-subtle);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s cubic-bezier(0.25, 0.1, 0.25, 1), box-shadow 0.3s cubic-bezier(0.25, 0.1, 0.25, 1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .bento-card:hover {
            transform: scale(1.012);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.07);
        }

        .card-eyebrow {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .card-title {
            margin: 0 0 22px 0;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--text-primary);
        }

        .link-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .link-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: var(--bg-pill);
            padding: 12px 16px;
            border-radius: 14px;
            transition: background-color 0.2s ease;
        }

        .link-row:hover {
            background: #ededf0;
        }

        .link-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .tag {
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 999px;
            flex-shrink: 0;
            letter-spacing: -0.01em;
        }

        .tag-latihan {
            background: rgba(0, 113, 227, 0.1);
            color: var(--accent-blue);
        }

        .tag-tugas {
            background: rgba(29, 29, 31, 0.08);
            color: var(--text-primary);
        }

        .main-link {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-primary);
            text-decoration: none;
            letter-spacing: -0.01em;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .main-link:hover {
            color: var(--accent-blue);
        }

        .chevron {
            color: var(--accent-blue);
            font-size: 15px;
            font-weight: 600;
            transition: transform 0.2s ease;
        }

        .main-link:hover .chevron {
            transform: translateX(3px);
        }

        .api-pill {
            font-family: "SF Mono", ui-monospace, Menlo, monospace;
            font-size: 11.5px;
            color: var(--accent-blue);
            background: #ffffff;
            border: 1px solid rgba(0, 113, 227, 0.2);
            padding: 4px 10px;
            border-radius: 999px;
            text-decoration: none;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .api-pill:hover {
            background: var(--accent-blue);
            color: #ffffff;
            border-color: var(--accent-blue);
        }

        footer {
            text-align: center;
            margin-top: 56px;
            padding-top: 24px;
            border-top: 1px solid var(--border-subtle);
            font-size: 12px;
            color: var(--text-secondary);
        }
    </style>
</head>
<body>

    <nav class="top-nav">
        <div class="nav-inner">
            <span class="nav-brand">Pemrograman Web 2</span>
            <span class="nav-meta">Laravel Portfolio &middot; Pertemuan 13 – 19</span>
        </div>
    </nav>

    <div class="container">
        <header class="hero">
            <span class="eyebrow">Arsitektur Web Modern</span>
            <h1>Kumpulan Latihan &amp; Tugas.</h1>
            <p class="subtitle">Eksplorasi lengkap MVC, Autentikasi, RESTful API, Automated Testing, Pelaporan Dokumen, hingga Audit Keamanan Web dalam satu ekosistem Laravel.</p>
        </header>

        <main class="bento-grid">
            <!-- Pertemuan 13 -->
            <section class="bento-card">
                <div>
                    <div class="card-eyebrow">Pertemuan 13</div>
                    <h2 class="card-title">Konsep MVC pada Laravel</h2>
                </div>
                <div class="link-list">
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-latihan">Latihan</span>
                            <a href="{{ url('/matakuliah') }}" class="main-link">
                                Katalog Mata Kuliah <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-tugas">Tugas</span>
                            <a href="{{ url('/laboratorium') }}" class="main-link">
                                Direktori &amp; Inventaris Laboratorium <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Pertemuan 14 -->
            <section class="bento-card">
                <div>
                    <div class="card-eyebrow">Pertemuan 14</div>
                    <h2 class="card-title">Autentikasi &amp; Otorisasi</h2>
                </div>
                <div class="link-list">
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-latihan">Latihan</span>
                            <a href="{{ url('/login') }}" class="main-link">
                                Portal Akademik Multi-Role <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-tugas">Tugas</span>
                            <a href="{{ url('/perpus/login') }}" class="main-link">
                                Login &amp; Hak Akses E-Perpustakaan <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Pertemuan 15 -->
            <section class="bento-card">
                <div>
                    <div class="card-eyebrow">Pertemuan 15</div>
                    <h2 class="card-title">RESTful API</h2>
                </div>
                <div class="link-list">
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-latihan">Latihan</span>
                            <a href="{{ url('/client-mahasiswa') }}" class="main-link">
                                Client API Mahasiswa <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                        <a href="{{ url('/api/mahasiswa') }}" target="_blank" class="api-pill">/api/mahasiswa</a>
                    </div>
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-tugas">Tugas</span>
                            <a href="{{ url('/perpus/katalog-api') }}" class="main-link">
                                Katalog E-Perpustakaan <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                        <a href="{{ url('/api/buku') }}" target="_blank" class="api-pill">/api/buku</a>
                    </div>
                </div>
            </section>

            <!-- Pertemuan 16 -->
            <section class="bento-card">
                <div>
                    <div class="card-eyebrow">Pertemuan 16</div>
                    <h2 class="card-title">Pengujian &amp; Debugging</h2>
                </div>
                <div class="link-list">
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-latihan">Latihan</span>
                            <a href="{{ url('/uji-nilai') }}" class="main-link">
                                Kalkulator IP Mahasiswa <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-tugas">Tugas</span>
                            <a href="{{ url('/perpus/uji-peminjaman') }}" class="main-link">
                                Peminjaman Buku E-Perpustakaan <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Pertemuan 17 -->
            <section class="bento-card">
                <div>
                    <div class="card-eyebrow">Pertemuan 17</div>
                    <h2 class="card-title">Export PDF, Excel &amp; Cetak</h2>
                </div>
                <div class="link-list">
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-latihan">Latihan</span>
                            <a href="{{ url('/laporan') }}" class="main-link">
                                Laporan Kas Himpunan Mahasiswa <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-tugas">Tugas</span>
                            <a href="{{ url('/perpus/laporan') }}" class="main-link">
                                Laporan Stok Buku E-Perpustakaan <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Pertemuan 19 -->
            <section class="bento-card">
                <div>
                    <div class="card-eyebrow">Pertemuan 19</div>
                    <h2 class="card-title">Keamanan Web: XSS &amp; SQLi</h2>
                </div>
                <div class="link-list">
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-latihan">Latihan</span>
                            <a href="{{ url('/lab-keamanan') }}" class="main-link">
                                Laboratorium Uji Keamanan Web <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                    <div class="link-row">
                        <div class="link-left">
                            <span class="tag tag-tugas">Tugas</span>
                            <a href="{{ url('/perpus/audit-keamanan') }}" class="main-link">
                                Audit Buku Anti-SQLi &amp; Anti-XSS <span class="chevron">&rsaquo;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer>
            Dibangun dengan Laravel &middot; Seluruh modul telah terintegrasi.
        </footer>
    </div>

</body>
</html>